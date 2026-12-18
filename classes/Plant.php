<?php
require_once 'classes/Admin.php';

// Заводи: додавати, перейменовувати й видаляти може лише супер-адмін
class Plant extends Admin {

	function add()
	{
		$this->requireSuper();
		$id   = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$name = isset($_REQUEST['name']) ? mb_substr(trim(strip_tags($_REQUEST['name'])), 0, 100) : '';

		if($name === '')
			return $this->respondAdmin("Вкажіть назву заводу");
		if($this->db->getOne("SELECT COUNT(`id`) FROM `plants` WHERE `name` = ? AND `id` <> ?", array($name, $id)) >= 1)
			return $this->respondAdmin("Завод з такою назвою вже існує");

		if($id > 0){
			$this->db->execute("UPDATE `plants` SET `name` = ? WHERE `id` = ?", array($name, $id));
			return $this->respondAdmin("Дані оновлено");
		}
		$this->db->execute("INSERT INTO `plants` (`name`) VALUES (?)", array($name));
		return $this->respondAdmin("Завод додано");
	}

	function edit()
	{
		$this->requireSuper();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		if($id > 0){
			$response = $this->db->getRow("SELECT `id`, `name` FROM `plants` WHERE `id` = ?", array($id));
			if(!$response)
				$this->deny("Завод не знайдено");
			$title = 'Редагувати ( '.htmlspecialchars($response['name']).' )';
		}else{
			$response = array('id'=>'', 'name'=>'');
			$title = 'Додати завод';
		}
		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addPlant');
		$this->tpl->assign("divID", 'plant');
		$this->tpl->assign("response", $response);
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$this->requireSuper();
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$row = $this->db->getRow("SELECT `id`, `name` FROM `plants` WHERE `id` = ?", array($id));
		if(!$row)
			return $this->respondAdmin("Завод не знайдено");

		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", htmlspecialchars($row['name']));
			echo json_encode(array("main"=>$this->tpl->fetch('include/modals.tpl')));
			return;
		}

		$floors = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `floors` WHERE `plant_id` = ?", array($id));
		$users  = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `plant_id` = ?", array($id));
		if($floors > 0 || $users > 0)
			return $this->respondAdmin("Завод не порожній (поверхів: $floors, користувачів: $users). Спочатку видаліть або перенесіть їх.");

		$this->db->execute("DELETE FROM `user_plants` WHERE `plant_id` = ?", array($id));
		$this->db->execute("DELETE FROM `plants` WHERE `id` = ?", array($id));
		return $this->respondAdmin("Завод видалено");
	}
}
