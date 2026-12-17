<?php
// Поточний користувач, його роль і доступ до заводів.
// Окремий клас, щоб не чіпати App.php: усі контролери успадковують його замість App.
class ScopedApp extends App {
	const ROLE_SUPER = 'superadmin';
	const ROLE_ADMIN = 'admin';
	const ROLE_USER  = 'user';

	protected $userRow    = false;   // false - ще не завантажено, null - користувача немає в базі
	protected $factoryIds = null;    // id заводів, які бачить користувач
	protected $curFactory = null;    // вибраний завод

	public function ConnectTPL()
	{
		$tpl = parent::ConnectTPL();
		$this->assignAccess($tpl);
		return $tpl;
	}

	// Права й вибір заводу для шаблонів (викликається і для глобального $tpl на сторінках)
	function assignAccess($tpl)
	{
		$select = $this->getFactories('select');
		$tpl->assign('isSuper', $this->isSuper());
		$tpl->assign('isAdmin', $this->isAdmin());
		$tpl->assign('canEdit', $this->canEditCurrent());
		$tpl->assign('factorySelect', $select);
		$tpl->assign('curFactory', $this->getCurrentFactory());
		$tpl->assign('showFactorySelect', $this->isSuper() || count($select) > 1);
	}

	// ---------- Користувач і ролі ----------

	function roles()
	{
		return array(self::ROLE_SUPER, self::ROLE_ADMIN, self::ROLE_USER);
	}

	function roleNames()
	{
		return array(
			self::ROLE_SUPER => 'Супер-адмін',
			self::ROLE_ADMIN => 'Адмін заводу',
			self::ROLE_USER  => 'Користувач'
		);
	}

	// Рядок поточного користувача (id, name, role) або null
	function currentUser()
	{
		if($this->userRow !== false)
			return $this->userRow;
		$this->userRow = null;
		if(!defined('USER') || USER == '')
			return null;

		$row = false;
		try{
			$row = $this->db->getRow("SELECT `id`, `name`, `role` FROM `users` WHERE `name` = ?", array(USER));
		}catch(Throwable $e){
			$row = false;
		}
		if(!$row){
			// колонки role ще немає (не виконано sql/factories.sql) - користувач без прав редагування
			try{
				$row = $this->db->getRow("SELECT `id`, `name` FROM `users` WHERE `name` = ?", array(USER));
				if($row) $row['role'] = self::ROLE_USER;
			}catch(Throwable $e){
				$row = false;
			}
		}
		if($row && count($row)){
			if(!isset($row['role']) || !in_array($row['role'], $this->roles(), true))
				$row['role'] = self::ROLE_USER;
			$this->userRow = $row;
		}
		return $this->userRow;
	}

	function login()
	{
		return $this->currentUser() !== null;
	}

	function isSuper()
	{
		$u = $this->currentUser();
		return $u && $u['role'] === self::ROLE_SUPER;
	}

	// супер-адмін або адмін заводу
	function isAdmin()
	{
		$u = $this->currentUser();
		return $u && ($u['role'] === self::ROLE_SUPER || $u['role'] === self::ROLE_ADMIN);
	}

	// Загальний дозвіл на дії контролера (add/edit/delete/...). Перевірка конкретного заводу - у самих методах.
	function canDo($action)
	{
		return $this->isAdmin();
	}

	// ---------- Заводи ----------

	// id заводів, які бачить користувач: супер-адмін - усі, інші - призначені йому
	function userFactoryIds()
	{
		if($this->factoryIds !== null)
			return $this->factoryIds;
		$ids = array();
		$u = $this->currentUser();
		if($u){
			try{
				if($u['role'] === self::ROLE_SUPER)
					$rows = $this->db->getArray("SELECT `id` FROM `factories` ORDER BY `name`");
				else
					$rows = $this->db->getArray("SELECT f.`id` FROM `factories` f INNER JOIN `user_factories` uf ON uf.`factory_id` = f.`id` WHERE uf.`user_id` = ? ORDER BY f.`name`", array((int)$u['id']));
			}catch(Throwable $e){
				$rows = array();
			}
			foreach((array)$rows as $r)
				$ids[] = (int)$r['id'];
		}
		$this->factoryIds = $ids;
		return $ids;
	}

	// Доступні заводи: 'select' => array(id => name), інакше array(id => рядок)
	function getFactories($param = false)
	{
		$out = array();
		$ids = $this->userFactoryIds();
		if(!count($ids))
			return $out;
		$in = implode(',', array_map('intval', $ids));
		try{
			$rows = $this->db->getArray("SELECT * FROM `factories` WHERE `id` IN (".$in.") ORDER BY `name`");
		}catch(Throwable $e){
			$rows = array();
		}
		foreach((array)$rows as $f)
			$out[$f['id']] = ($param == 'select') ? $f['name'] : $f;
		return $out;
	}

	// Вибраний завод: ?factory=ID, інакше останній вибраний (cookie), інакше перший доступний
	function getCurrentFactory()
	{
		if($this->curFactory !== null)
			return $this->curFactory;
		$ids = $this->userFactoryIds();
		$cur = 0;
		if(isset($_GET['factory']) && in_array((int)$_GET['factory'], $ids, true)){
			$cur = (int)$_GET['factory'];
			@setcookie('leomap_factory', $cur, time()+86400*365);
		}elseif(isset($_COOKIE['leomap_factory']) && in_array((int)$_COOKIE['leomap_factory'], $ids, true)){
			$cur = (int)$_COOKIE['leomap_factory'];
		}elseif(count($ids)){
			$cur = $ids[0];
		}
		$this->curFactory = $cur;
		return $cur;
	}

	function canSeeFactory($factoryId)
	{
		return in_array((int)$factoryId, $this->userFactoryIds(), true);
	}

	// Редагувати поверхи й пристрої заводу: супер-адмін або адмін цього заводу
	function canManageFactory($factoryId)
	{
		return (int)$factoryId > 0 && $this->isAdmin() && $this->canSeeFactory($factoryId);
	}

	function canEditCurrent()
	{
		return $this->canManageFactory($this->getCurrentFactory());
	}

	// ---------- Поверхи й пристрої в межах заводу ----------

	function floorFactory($floorId)
	{
		if((int)$floorId <= 0)
			return 0;
		try{
			return (int)$this->db->getOne("SELECT `factory_id` FROM `floors` WHERE `id` = ?", array((int)$floorId));
		}catch(Throwable $e){
			return 0;
		}
	}

	function canSeeFloor($floorId)
	{
		$f = $this->floorFactory($floorId);
		return $f > 0 && $this->canSeeFactory($f);
	}

	function canEditFloor($floorId)
	{
		return $this->canManageFactory($this->floorFactory($floorId));
	}

	function deviceFloor($deviceId)
	{
		if((int)$deviceId <= 0)
			return 0;
		return (int)$this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array((int)$deviceId));
	}

	function canEditDevice($deviceId)
	{
		return $this->canEditFloor($this->deviceFloor($deviceId));
	}

	// Поверхи лише вибраного заводу
	function getFloors($param = false)
	{
		$floors = array();
		$fid = $this->getCurrentFactory();
		if($fid <= 0)
			return $floors;
		try{
			$rows = $this->db->getArray("SELECT * FROM `floors` WHERE `factory_id` = ? ORDER BY `id`", array($fid));
		}catch(Throwable $e){
			$rows = array();
		}
		foreach((array)$rows as $f){
			$floors[$f['id']] = ($param == 'select') ? $f['name'] : $f;
		}
		return $floors;
	}

	// Схему поверху з чужого (недоступного) заводу не віддаємо
	function getFloorRow($id = false)
	{
		if($id && !$this->canSeeFloor($id))
			$id = false;
		return parent::getFloorRow($id);
	}

	// ---------- Відповіді про відмову ----------

	protected function denyJson($message = "Недостатньо прав для цієї дії")
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array("message"=>$message));
	}

	protected function denyHtml()
	{
		http_response_code(403);
		echo 'Недостатньо прав для цієї дії';
	}
}
