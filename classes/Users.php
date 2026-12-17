<?php
// Адміністрування користувачів: хто має доступ до карти (таблиця users)
class Users extends App {

	function tableTitle()
	{
		return array("№"=>"55px", "Користувач"=>"");
	}

	function getUsers()
	{
		$users = array();
		foreach ((array)$this->db->getArray("SELECT * FROM `users` ORDER BY `name`") as $u){
			$users[$u['id']] = $u;
		}
		return $users;
	}

	// Відповідь JSON: оновлений список + повідомлення
	private function respond($message)
	{
		$this->tpl->assign("tableTitle", $this->tableTitle());
		$this->tpl->assign("list", $this->getUsers());
		$this->tpl->assign("tab", 'Users');
		$main = $this->tpl->fetch('include/users.tpl');
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array("message"=>$message, "main"=>$main));
	}

	function add()
	{
		$id   = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$name = isset($_REQUEST['name']) ? trim(strip_tags($_REQUEST['name'])) : '';
		$name = mb_substr($name, 0, 100);

		if($name === ''){
			return $this->respond("Вкажіть ім'я користувача");
		}
		if($this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `name` = ? AND `id` <> ?", array($name, $id)) >= 1){
			return $this->respond("Такий користувач вже існує");
		}

		if($id > 0){
			$this->db->execute("UPDATE `users` SET `name` = ? WHERE `id` = ?", array($name, $id));
			$message = "Дані оновлено";
		}else{
			$this->db->execute("INSERT INTO `users` (`name`) VALUES (?)", array($name));
			$message = "Користувача додано";
		}
		$this->respond($message);
	}

	function edit()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$response = array('id'=>'', 'name'=>'');
		if($id > 0){
			$row = $this->db->getRow("SELECT * FROM `users` WHERE `id` = ?", array($id));
			if($row) $response = $row;
		}

		$this->tpl->assign("title", $id > 0 ? 'Редагувати ( '.htmlspecialchars($response['name']).' )' : 'Додати користувача');
		$this->tpl->assign("form", 'addUser');
		$this->tpl->assign("controller", 'Users');
		$this->tpl->assign("divID", 'users');
		$this->tpl->assign("response", $response);
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$row = $this->db->getRow("SELECT * FROM `users` WHERE `id` = ?", array($id));

		// спочатку підтвердження
		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", $row ? htmlspecialchars($row['name']) : '');
			$main = $this->tpl->fetch('include/modals.tpl');
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(array("main"=>$main));
			return;
		}

		if(!$row){
			return $this->respond("Користувача не знайдено");
		}
		if(mb_strtolower($row['name']) === mb_strtolower((string)USER)){
			return $this->respond("Не можна видалити себе");
		}
		if((int)$this->db->getOne("SELECT COUNT(`id`) FROM `users`") <= 1){
			return $this->respond("Не можна видалити останнього користувача");
		}
		$this->db->execute("DELETE FROM `users` WHERE `id` = ?", array($id));
		$this->respond("Дані видалено");
	}
}
