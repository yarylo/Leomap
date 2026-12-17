<?php
// Адміністрування користувачів: хто до яких заводів належить і що може бачити.
// Супер-адмін керує всіма; адмін заводу - лише користувачами свого заводу та лише в межах свого заводу.
class Admin extends ScopedApp {

	function canDo($action)
	{
		return $this->isAdmin();
	}

	// ---------- Дані для сторінки ----------

	// Користувачі, якими може керувати поточний користувач
	function getUsers()
	{
		$me = $this->currentUser();
		$isSuper = $this->isSuper();
		$where = '';
		if(!$isSuper){
			$ids = $this->userFactoryIds();
			if(!count($ids))
				return array();
			$in = implode(',', array_map('intval', $ids));
			$where = "WHERE u.`role` <> 'superadmin' AND u.`id` IN (SELECT `user_id` FROM `user_factories` WHERE `factory_id` IN (".$in."))";
		}
		$query = "SELECT u.`id`, u.`name`, u.`role`, GROUP_CONCAT(f.`name` ORDER BY f.`name` SEPARATOR ', ') AS factories "
			."FROM `users` u LEFT JOIN `user_factories` uf ON uf.`user_id` = u.`id` LEFT JOIN `factories` f ON f.`id` = uf.`factory_id` "
			.$where." GROUP BY u.`id`, u.`name`, u.`role` ORDER BY u.`name`";

		$users = array();
		try{
			$rows = $this->db->getArray($query);
		}catch(Throwable $e){
			$rows = array();
		}
		foreach((array)$rows as $r){
			$r['is_self'] = ($me && (int)$r['id'] == (int)$me['id']);
			$r['can_del'] = !$r['is_self'] && ($isSuper || $this->userInsideScope($r['id']));
			$users[$r['id']] = $r;
		}
		return $users;
	}

	// Всі заводи з кількістю поверхів і користувачів (лише супер-адмін)
	function getFactoryRows()
	{
		$rows = array();
		try{
			$list = $this->db->getArray("SELECT f.`id`, f.`name`, (SELECT COUNT(*) FROM `floors` WHERE `factory_id` = f.`id`) AS floors_cnt, (SELECT COUNT(*) FROM `user_factories` WHERE `factory_id` = f.`id`) AS users_cnt FROM `factories` f ORDER BY f.`name`");
		}catch(Throwable $e){
			$list = array();
		}
		foreach((array)$list as $r)
			$rows[$r['id']] = $r;
		return $rows;
	}

	function assignAdminVars($tpl)
	{
		$tpl->assign('users', $this->getUsers());
		$tpl->assign('roleNames', $this->roleNames());
		$tpl->assign('factoryRows', $this->isSuper() ? $this->getFactoryRows() : array());
	}

	// Перемальовати сторінку адміністрування і віддати її у відповіді AJAX
	protected function renderAdmin($message)
	{
		$this->assignAdminVars($this->tpl);
		$this->tpl->assign('tab', 'Admin');
		$main = $this->tpl->fetch('include/admin.tpl');
		echo json_encode(array("message"=>$message, "main"=>$main));
	}

	// ---------- Права на користувача ----------

	// Чи може поточний користувач редагувати користувача $id
	function canManageUserId($id)
	{
		$id = (int)$id;
		if($id <= 0 || !$this->isAdmin())
			return false;
		if($this->isSuper())
			return (int)$this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `id` = ?", array($id)) > 0;

		// адмін заводу: не супер-адміна і лише того, хто належить хоча б до одного з його заводів
		$role = $this->db->getOne("SELECT `role` FROM `users` WHERE `id` = ?", array($id));
		if(!$role || $role === self::ROLE_SUPER)
			return false;
		$ids = $this->userFactoryIds();
		if(!count($ids))
			return false;
		$in = implode(',', array_map('intval', $ids));
		return (int)$this->db->getOne("SELECT COUNT(*) FROM `user_factories` WHERE `user_id` = ? AND `factory_id` IN (".$in.")", array($id)) > 0;
	}

	// Усі заводи користувача $id входять у заводи поточного користувача (щоб видалення не зачіпило чужий завод)
	function userInsideScope($id)
	{
		$ids = $this->userFactoryIds();
		if(!count($ids))
			return false;
		$in = implode(',', array_map('intval', $ids));
		return (int)$this->db->getOne("SELECT COUNT(*) FROM `user_factories` WHERE `user_id` = ? AND `factory_id` NOT IN (".$in.")", array((int)$id)) == 0;
	}

	// id заводів користувача
	function getUserFactoryList($id)
	{
		$ids = array();
		foreach((array)$this->db->getArray("SELECT `factory_id` FROM `user_factories` WHERE `user_id` = ?", array((int)$id)) as $r)
			$ids[] = (int)$r['factory_id'];
		return $ids;
	}

	// ---------- Дії (викликаються з index.php) ----------

	function add()
	{
		$me = $this->currentUser();
		$uid = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$old = false;
		if($uid > 0){
			if(!$this->canManageUserId($uid))
				return $this->renderAdmin("Недостатньо прав для цієї дії");
			$old = $this->db->getRow("SELECT `id`, `name`, `role` FROM `users` WHERE `id` = ?", array($uid));
		}
		$isSelf = ($me && $uid > 0 && (int)$me['id'] == $uid);

		// логін
		$name = isset($_REQUEST['name']) ? trim(strip_tags($_REQUEST['name'])) : '';
		$name = mb_substr($name, 0, 100);
		if($isSelf && $old)
			$name = $old['name'];   // власний логін не міняємо, щоб не заблокувати себе
		if($name === '')
			return $this->renderAdmin("Вкажіть логін користувача");
		if(preg_match('/\s/u', $name))
			return $this->renderAdmin("Логін не може містити пробілів");
		if($this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `name` = ? AND `id` <> ?", array($name, $uid)) >= 1)
			return $this->renderAdmin("Користувач з таким логіном вже існує");

		// роль: адмін заводу може призначати лише admin/user; власну роль не міняємо
		$role = isset($_REQUEST['role']) ? $_REQUEST['role'] : self::ROLE_USER;
		$allowedRoles = $this->isSuper() ? $this->roles() : array(self::ROLE_ADMIN, self::ROLE_USER);
		if(!in_array($role, $allowedRoles, true))
			$role = self::ROLE_USER;
		if($isSelf && $old)
			$role = $old['role'];

		// заводи: можна керувати лише тими, які бачить поточний користувач; інші заводи цього користувача не зачіпаємо
		$allowed = array_map('intval', array_keys($this->getFactories('select')));
		$selected = array();
		foreach($_REQUEST as $k => $v){
			if(preg_match('/^fac_(\d+)$/', $k, $m) && $v !== '' && in_array((int)$m[1], $allowed, true))
				$selected[] = (int)$m[1];
		}
		$kept = 0;
		if($uid > 0){
			foreach($this->getUserFactoryList($uid) as $fid){
				if(!in_array($fid, $allowed, true)) $kept++;
			}
		}
		if($role !== self::ROLE_SUPER && count($selected) + $kept == 0)
			return $this->renderAdmin("Вкажіть хоча б один завод для користувача");

		if($uid > 0){
			$this->db->execute("UPDATE `users` SET `name` = ?, `role` = ? WHERE `id` = ?", array($name, $role, $uid));
			$message = "Дані оновлено";
		}else{
			$this->db->execute("INSERT INTO `users` (`name`, `role`) VALUES (?, ?)", array($name, $role));
			$uid = (int)$this->db->Insert_ID();
			$message = "Користувача додано";
		}

		if($uid > 0 && count($allowed)){
			$in = implode(',', $allowed);
			$this->db->execute("DELETE FROM `user_factories` WHERE `user_id` = ? AND `factory_id` IN (".$in.")", array($uid));
			foreach($selected as $fid)
				$this->db->execute("INSERT IGNORE INTO `user_factories` (`user_id`, `factory_id`) VALUES (?, ?)", array($uid, $fid));
		}

		$this->renderAdmin($message);
	}

	function edit()
	{
		$me = $this->currentUser();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$selected = array();
		if($id > 0){
			if(!$this->canManageUserId($id))
				return $this->denyHtml();
			$response = $this->db->getRow("SELECT `id`, `name`, `role` FROM `users` WHERE `id` = ?", array($id));
			if(!$response)
				return $this->denyHtml();
			$selected = $this->getUserFactoryList($id);
			$title = 'Редагувати ( '.htmlspecialchars($response['name']).' )';
		}else{
			$response = array('id'=>'', 'name'=>'', 'role'=>self::ROLE_USER);
			$title = 'Додати користувача';
		}

		$roleNames = $this->roleNames();
		if(!$this->isSuper())
			unset($roleNames[self::ROLE_SUPER]);

		$factoryList = array();
		foreach($this->getFactories('select') as $fid => $fname)
			$factoryList[] = array('id'=>$fid, 'name'=>$fname, 'checked'=>in_array((int)$fid, $selected, true));

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addUser');
		$this->tpl->assign("controller", 'Admin');
		$this->tpl->assign("divID", 'user');
		$this->tpl->assign("response", $response);
		$this->tpl->assign("roles", $roleNames);
		$this->tpl->assign("factoryList", $factoryList);
		$this->tpl->assign("isSelf", ($me && $id > 0 && (int)$me['id'] == $id));
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			if(!$this->canManageUserId($id))
				return $this->denyHtml();
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", htmlspecialchars((string)$this->db->getOne("SELECT `name` FROM `users` WHERE `id` = ?", array($id))));
			$main = $this->tpl->fetch('include/modals.tpl');
			echo json_encode(array("main"=>$main));
			return;
		}

		$me = $this->currentUser();
		if($me && (int)$me['id'] == $id)
			$message = "Не можна видалити власний обліковий запис";
		elseif(!$this->canManageUserId($id))
			$message = "Недостатньо прав для цієї дії";
		elseif(!$this->isSuper() && !$this->userInsideScope($id))
			$message = "Користувач належить і іншому заводу. Приберіть його зі свого заводу в редагуванні";
		else{
			$this->db->execute("DELETE FROM `user_factories` WHERE `user_id` = ?", array($id));
			$this->db->execute("DELETE FROM `users` WHERE `id` = ?", array($id));
			$message = "Користувача видалено";
		}
		$this->renderAdmin($message);
	}
}
