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
		// новий завод одразу отримує набір типів пристроїв першого заводу (далі редагується окремо)
		$newId = (int)$this->db->Insert_ID();
		$src = (int)$this->db->getOne("SELECT MIN(`id`) FROM `plants` WHERE `id` <> ?", array($newId));
		if($newId > 0 && $src > 0)
			$this->db->execute("INSERT INTO `devicetype` (`name`, `port_quantity`, `icon`, `size_w`, `size_h`, `ping`, `browser_conf`, `selectable`, `cabinet`, `description`, `color`, `plant_id`) SELECT `name`, `port_quantity`, `icon`, `size_w`, `size_h`, `ping`, `browser_conf`, `selectable`, `cabinet`, `description`, `color`, ? FROM `devicetype` WHERE `plant_id` = ?", array($newId, $src));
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

		$floors  = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `floors` WHERE `plant_id` = ?", array($id));
		$devices = (int)$this->db->getOne("SELECT COUNT(d.`id`) FROM `device` d JOIN `floors` f ON f.`id` = d.`floor` WHERE f.`plant_id` = ?", array($id));
		$users   = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `users` WHERE `plant_id` = ?", array($id));

		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$what = htmlspecialchars($row['name']);
			if($floors || $users)
				$what .= " &mdash; буде видалено разом з вмістом: поверхів $floors, пристроїв $devices"
					.($users ? "; користувачів і груп ($users) буде відкріплено від заводу і вони втратять доступ до нього" : "");
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", $what);
			echo json_encode(array("main"=>$this->tpl->fetch('include/modals.tpl')));
			return;
		}

		// каскад: пристрої, поверхи (з файлами схем), прив'язки користувачів
		require_once __DIR__.'/Floor.php';
		$files = array();
		foreach((array)$this->db->getArray("SELECT `id`, `image` FROM `floors` WHERE `plant_id` = ?", array($id)) as $f){
			$this->db->execute("DELETE FROM `device` WHERE `floor` = ?", array((int)$f['id']));
			$this->db->execute("DELETE FROM `floors` WHERE `id` = ?", array((int)$f['id']));
			$files[] = $f['image'];
		}
		$this->db->execute("UPDATE `users` SET `plant_id` = NULL WHERE `plant_id` = ?", array($id));
		$this->db->execute("DELETE FROM `user_plants` WHERE `plant_id` = ?", array($id));
		$this->db->execute("DELETE FROM `devicetype` WHERE `plant_id` = ?", array($id));
		$this->db->execute("DELETE FROM `plants` WHERE `id` = ?", array($id));
		foreach($files as $path){
			if($path && strpos($path, Floor::UPLOAD_DIR) === 0 && strpos($path, '..') === false){
				$full = dirname(__DIR__).'/'.$path;
				if(is_file($full)) @unlink($full);
			}
		}
		return $this->respondAdmin("Завод видалено");
	}
}
