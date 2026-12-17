<?php
class Floor extends App {
	const UPLOAD_DIR = 'uploads/floors/';
	const MAX_SIZE   = 20971520; // 20 MB

	private function respond($ok, $message, $extra = array())
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array_merge(array("ok"=>$ok, "message"=>$message), $extra));
	}

	function add()
	{
		$id   = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$name = isset($_REQUEST['name']) ? trim(strip_tags($_REQUEST['name'])) : '';
		$name = mb_substr($name, 0, 100);

		// Завод: для наявного поверху - його завод, для нового - вказаний у формі. Редагувати може супер-адмін або адмін заводу.
		$old = false;
		if($id > 0){
			$old = $this->db->getRow("SELECT * FROM `floors` WHERE `id` = ?", array($id));
			if(!$old){
				return $this->respond(false, "Поверх не знайдено");
			}
			$plant = (int)$old['plant_id'];
		}else{
			$plant = isset($_REQUEST['plant_id']) ? (int)$_REQUEST['plant_id'] : 0;
		}
		$this->requireEdit($plant);

		if($name === ''){
			return $this->respond(false, "Вкажіть назву поверху");
		}
		if($this->db->getOne("SELECT COUNT(`id`) FROM `floors` WHERE `name` = ? AND `plant_id` = ? AND `id` <> ?", array($name, $plant, $id)) >= 1){
			return $this->respond(false, "Поверх з такою назвою вже існує на цьому заводі");
		}

		$img = null;
		if(isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE){
			$img = $this->saveImage($_FILES['image']);
			if(is_string($img)){
				return $this->respond(false, $img);
			}
		}

		if($id > 0){
			if($img){
				$this->db->execute("UPDATE `floors` SET `name` = ?, `image` = ?, `width` = ?, `height` = ? WHERE `id` = ?",
					array($name, $img[0], $img[1], $img[2], $id));
				$this->deleteImageFile($old['image']);
			}else{
				$this->db->execute("UPDATE `floors` SET `name` = ? WHERE `id` = ?", array($name, $id));
			}
			return $this->respond(true, "Дані оновлено", array("floor_id"=>$id));
		}

		if($img){
			$this->db->execute("INSERT INTO `floors` (`name`, `plant_id`, `image`, `width`, `height`) VALUES (?, ?, ?, ?, ?)",
				array($name, $plant, $img[0], $img[1], $img[2]));
		}else{
			$this->db->execute("INSERT INTO `floors` (`name`, `plant_id`) VALUES (?, ?)", array($name, $plant));
		}
		return $this->respond(true, "Поверх додано", array("floor_id"=>(int)$this->db->Insert_ID()));
	}

	function edit()
	{
		$response = '';
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		if($id > 0){
			$response = $this->db->getRow("SELECT * FROM `floors` WHERE `id` = ?", array($id));
			if(!$response)
				$this->deny("Поверх не знайдено");
			$plant = (int)$response['plant_id'];
		}else{
			// новий поверх: завод передається з карти (param), інакше поточний
			$plant = (isset($_REQUEST['param']) && (int)$_REQUEST['param'] > 0) ? (int)$_REQUEST['param'] : $this->getCurrentPlant();
			$response = array('plant_id'=>$plant);
		}
		$this->requireEdit($plant);
		$title = ($id > 0 && $response) ? 'Редагувати поверх ( '.htmlspecialchars($response['name']).' )' : 'Додати поверх';

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addFloor');
		$this->tpl->assign("controller", 'Floor');
		$this->tpl->assign("divID", 'floor');
		$this->tpl->assign("response", $response);
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
		$row = $this->db->getRow("SELECT * FROM `floors` WHERE `id` = ?", array($id));
		if(!$row){
			return $this->respond(false, "Поверх не знайдено");
		}
		$this->requireEdit((int)$row['plant_id']);
		$cnt = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `device` WHERE `floor` = ?", array($id));
		if($cnt > 0){
			return $this->respond(false, "На поверсі є обладнання ($cnt). Спочатку перенесіть або видаліть його.");
		}
		$this->db->execute("DELETE FROM `floors` WHERE `id` = ?", array($id));
		$this->deleteImageFile($row['image']);
		return $this->respond(true, "Поверх видалено");
	}

	// Повертає array(шлях, ширина, висота) або рядок з помилкою
	private function saveImage($file)
	{
		if($file['error'] !== UPLOAD_ERR_OK){
			return "Помилка завантаження файлу (код ".$file['error'].")";
		}
		if($file['size'] > self::MAX_SIZE){
			return "Файл завеликий (максимум 20 МБ)";
		}
		$info  = @getimagesize($file['tmp_name']);
		$types = array(IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_GIF=>'gif', IMAGETYPE_WEBP=>'webp');
		if(!$info || !isset($types[$info[2]])){
			return "Дозволені лише зображення JPG, PNG, GIF, WEBP";
		}
		$dir = dirname(__DIR__).'/'.self::UPLOAD_DIR;
		if(!is_dir($dir) && !@mkdir($dir, 0755, true)){
			return "Не вдалося створити папку для завантажень";
		}
		$name = 'floor_'.bin2hex(random_bytes(8)).'.'.$types[$info[2]];
		if(!move_uploaded_file($file['tmp_name'], $dir.$name)){
			return "Не вдалося зберегти файл (перевірте права на папку uploads/floors)";
		}
		return array(self::UPLOAD_DIR.$name, (int)$info[0], (int)$info[1]);
	}

	// Видаляємо лише файли, завантажені через цю форму (не img/ff.jpg)
	private function deleteImageFile($path)
	{
		if($path && strpos($path, self::UPLOAD_DIR) === 0 && strpos($path, '..') === false){
			$full = dirname(__DIR__).'/'.$path;
			if(is_file($full)) @unlink($full);
		}
	}
}
