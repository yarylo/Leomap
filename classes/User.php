<?php
require_once 'classes/Admin.php';

class User extends Admin {

	function add()
	{
		$this->requireAdmin();
		$me = $this->getUser();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

		$old = false;
		if($id > 0){
			$old = $this->db->getRow("SELECT `id`, `name`, `is_group`, `role`, `plant_id` FROM `users` WHERE `id` = ?", array($id));
			if(!$old)
				return $this->respondAdmin("Користувача не знайдено");
			if(!$this->canManageUser($old))
				$this->deny();
		}

		$name  = isset($_REQUEST['name']) ? trim($_REQUEST['name']) : '';
		$isGroup = $old ? (int)$old['is_group'] : (empty($_REQUEST['is_group']) ? 0 : 1);	// тип запису не змінюється після створення
		$role  = isset($_REQUEST['role']) ? $_REQUEST['role'] : 'user';
		$plant = isset($_REQUEST['plant_id']) ? (int)$_REQUEST['plant_id'] : 0;
		$extra = isset($_REQUEST['extra_plants']) ? array_map('intval', (array)$_REQUEST['extra_plants']) : array();

		$self = $old && in_array((int)$old['id'], $me['row_ids'], true);	// власний запис або група, через яку є доступ
		if($self){
			// власний запис не можна позбавити прав чи завода - інакше користувач заблокує сам себе
			$name = $old['name']; $role = $old['role']; $plant = (int)$old['plant_id'];
		}

		if($isGroup){
			if(!preg_match('/^[\w.\- @\\\\]{1,100}$/u', $name))
				return $this->respondAdmin("Вкажіть назву групи AD (літери, цифри, пробіл, . _ - @ \\, до 100 символів)");
		}elseif(!preg_match('/^[\w.\-@\\\\]{1,60}$/u', $name))
			return $this->respondAdmin("Вкажіть логін (літери, цифри, . _ - @ \\, до 60 символів)");

		if($this->isSuper()){
			$roles = array_keys($this->getRoleNames());
		}else{
			$roles = array('admin', 'user');
			if(!in_array($plant, $me['edit_plants'], true))
				$plant = (int)($me['edit_plants'][0] ?? 0);	// адмін заводу керує лише своїми заводами
			$extra = array();
		}
		if(!in_array($role, $roles, true) && !$self)
			return $this->respondAdmin("Недопустима роль");
		if(!$this->canSeePlant($plant))
			return $this->respondAdmin("Виберіть завод");

		if($this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `name` = ? AND `is_group` = ? AND `id` <> ?", array($name, $isGroup, $id)) >= 1)
			return $this->respondAdmin($isGroup ? "Група з такою назвою вже існує" : "Користувач з таким логіном вже існує");

		if($old && $old['role'] === 'superadmin' && $role !== 'superadmin'
			&& (int)$this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `role` = 'superadmin'") <= 1)
			return $this->respondAdmin("Не можна забрати роль в останнього супер-адміна");

		if($id > 0){
			$this->db->execute("UPDATE `users` SET `name` = ?, `role` = ?, `plant_id` = ? WHERE `id` = ?", array($name, $role, $plant, $id));
			$message = "Дані оновлено";
		}else{
			$this->db->execute("INSERT INTO `users` (`name`, `is_group`, `role`, `plant_id`) VALUES (?, ?, ?, ?)", array($name, $isGroup, $role, $plant));
			$id = (int)$this->db->Insert_ID();
			$message = ($isGroup ? "Групу додано" : "Користувача додано");
		}

		// Додаткові заводи для перегляду (лише для звичайного користувача; основний завод не дублюємо)
		$this->db->execute("DELETE FROM `user_plants` WHERE `user_id` = ?", array($id));
		if($role === 'user'){
			$visible = $this->getVisiblePlants();
			foreach(array_unique($extra) as $pid){
				if($pid != $plant && isset($visible[$pid]))
					$this->db->execute("INSERT INTO `user_plants` (`user_id`, `plant_id`) VALUES (?, ?)", array($id, $pid));
			}
		}
		return $this->respondAdmin($message);
	}

	function edit()
	{
		$this->requireAdmin();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		if($id > 0){
			$response = $this->db->getRow("SELECT `id`, `name`, `is_group`, `role`, `plant_id` FROM `users` WHERE `id` = ?", array($id));
			if(!$response)
				$this->deny("Користувача не знайдено");
			if(!$this->canManageUser($response))
				$this->deny();
			$rows = (array)$this->db->getArray("SELECT `plant_id` FROM `user_plants` WHERE `user_id` = ?", array($id));
			$response['extra'] = array_map('intval', array_column($rows, 'plant_id'));
			$title = 'Редагувати ( '.htmlspecialchars($response['name']).' )';
		}else{
			$newGroup = (isset($_REQUEST['param']) && $_REQUEST['param'] === 'group') ? 1 : 0;
			$response = array('id'=>'', 'name'=>'', 'role'=>'user', 'plant_id'=>$this->getCurrentPlant(), 'is_group'=>$newGroup, 'extra'=>array());
			$title = $newGroup ? 'Додати групу AD' : 'Додати користувача';
		}
		$me = $this->getUser();
		$roles = $this->getRoleNames();
		if(!$this->isSuper())
			unset($roles['superadmin']);

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addUser');
		$this->tpl->assign("divID", 'user');
		$this->tpl->assign("response", $response);
		$this->tpl->assign("roleOptions", $roles);
		$this->tpl->assign("plantOptions", $this->getVisiblePlants());
		$this->tpl->assign("isSuper", $this->isSuper());
		$this->tpl->assign("isSelf", $id > 0 && in_array($id, $me['row_ids'], true));
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$this->requireAdmin();
		$me = $this->getUser();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$row = $this->db->getRow("SELECT `id`, `name`, `is_group`, `role`, `plant_id` FROM `users` WHERE `id` = ?", array($id));
		if(!$row)
			return $this->respondAdmin("Користувача не знайдено");
		if(!$this->canManageUser($row))
			$this->deny();

		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", htmlspecialchars($row['name']));
			echo json_encode(array("main"=>$this->tpl->fetch('include/modals.tpl')));
			return;
		}

		if(in_array($id, $me['row_ids'], true))
			return $this->respondAdmin("Не можна видалити власний запис або групу, через яку у вас є доступ");
		if($row['role'] === 'superadmin' && (int)$this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `role` = 'superadmin'") <= 1)
			return $this->respondAdmin("Не можна видалити останнього супер-адміна");

		$this->db->execute("DELETE FROM `user_plants` WHERE `user_id` = ?", array($id));
		$this->db->execute("DELETE FROM `users` WHERE `id` = ?", array($id));
		return $this->respondAdmin("Користувача видалено");
	}
}
