<?php
// Заводи: додавати, перейменовувати та видаляти може лише супер-адмін.
// Поверхи й пристрої заводу додаються на карті, коли вибрано цей завод.
require_once __DIR__.'/Admin.php';

class Factory extends Admin {

	function canDo($action)
	{
		return $this->isSuper();
	}

	function add()
	{
		$id   = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$name = isset($_REQUEST['name']) ? trim(strip_tags($_REQUEST['name'])) : '';
		$name = mb_substr($name, 0, 100);

		if($name === ''){
			$message = "Вкажіть назву заводу";
		}elseif($this->db->getOne("SELECT COUNT(`id`) FROM `factories` WHERE `name` = ? AND `id` <> ?", array($name, $id)) >= 1){
			$message = "Завод з такою назвою вже існує";
		}elseif($id > 0){
			$this->db->execute("UPDATE `factories` SET `name` = ? WHERE `id` = ?", array($name, $id));
			$message = "Дані оновлено";
		}else{
			$this->db->execute("INSERT INTO `factories` (`name`) VALUES (?)", array($name));
			$message = "Завод додано. Оберіть його на карті, щоб додати поверхи та пристрої";
		}
		$this->renderAdmin($message);
	}

	function edit()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$response = array('id'=>'', 'name'=>'');
		if($id > 0){
			$row = $this->db->getRow("SELECT `id`, `name` FROM `factories` WHERE `id` = ?", array($id));
			if(!$row)
				return $this->denyHtml();
			$response = $row;
		}
		$title = ($id > 0) ? 'Редагувати завод ( '.htmlspecialchars($response['name']).' )' : 'Додати завод';

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addFactory');
		$this->tpl->assign("controller", 'Factory');
		$this->tpl->assign("divID", 'factory');
		$this->tpl->assign("response", $response);
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", htmlspecialchars((string)$this->db->getOne("SELECT `name` FROM `factories` WHERE `id` = ?", array($id))));
			$main = $this->tpl->fetch('include/modals.tpl');
			echo json_encode(array("main"=>$main));
			return;
		}

		$floors = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `floors` WHERE `factory_id` = ?", array($id));
		if($floors > 0){
			$message = "У заводі є поверхи ($floors). Спочатку видаліть їх.";
		}else{
			$this->db->execute("DELETE FROM `user_factories` WHERE `factory_id` = ?", array($id));
			$this->db->execute("DELETE FROM `factories` WHERE `id` = ?", array($id));
			$message = "Завод видалено";
		}
		$this->renderAdmin($message);
	}
}
