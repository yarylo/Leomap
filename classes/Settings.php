<?php
class Settings extends App {

	function tableTitle($part="DeviceType")
	{
		$tableTitle = array(
			"DeviceType"=>array("№"=>"55px",	"Name"=>"360px", "Ports"=>"50px", "Description"=>"", "Icon"=>"40px", "Width"=>"30px", "Height"=>"30px", "Ping"=>"20px", "Browser Conf"=>"150px", "Selectable"=>"20px", "Cabinet"=>"20px")
		);
		return $tableTitle[$part];
	}

	// Типи пристроїв належать заводу: редагувати їх може супер-адмін та адмін цього заводу
	function add()
	{
		$this->requireAdmin();
		$id = isset($_REQUEST['id']) ? (int)$this->validInputData($_REQUEST['id']) : 0;

		if($id > 0){
			$old = $this->db->getRow("SELECT `id`, `plant_id` FROM `devicetype` WHERE `id` = ?", array($id));
			if(!$old)
				$this->deny("Тип не знайдено");
			$plant = (int)$old['plant_id'];
		}else
			$plant = isset($_REQUEST['plant_id']) ? (int)$_REQUEST['plant_id'] : $this->getSettingsPlant();
		$this->requireEdit($plant);

		$name  = mb_substr(trim(strip_tags(isset($_REQUEST['name']) ? $_REQUEST['name'] : '')), 0, 100);
		$ports = (int)$this->validInputData(isset($_REQUEST['port_quantity']) ? $_REQUEST['port_quantity'] : '0');
		$data = array(
			'name'          => $name,
			'port_quantity' => $ports,
			'icon'          => substr(preg_replace('/[^a-zA-Z0-9\- ]/', '', isset($_REQUEST['icon']) ? $_REQUEST['icon'] : ''), 0, 20),
			'size_w'        => $this->numOr(isset($_REQUEST['size_w']) ? $_REQUEST['size_w'] : '', 50),
			'size_h'        => $this->numOr(isset($_REQUEST['size_h']) ? $_REQUEST['size_h'] : '', 50),
			'ping'          => empty($_REQUEST['ping']) ? 0 : 1,
			'browser_conf'  => empty($_REQUEST['browser_conf']) ? 0 : 1,
			'selectable'    => empty($_REQUEST['selectable']) ? 0 : 1,
			'cabinet'       => empty($_REQUEST['cabinet']) ? 0 : 1,
			'description'   => trim(strip_tags(isset($_REQUEST['description']) ? $_REQUEST['description'] : '')),
			'color'         => preg_match('/^#[0-9a-fA-F]{6}$/', isset($_REQUEST['color']) ? $_REQUEST['color'] : '') ? $_REQUEST['color'] : '',
		);

		if($name === ''){
			$message = "Вкажіть назву";
		}elseif(!$this->checkInsert($name, $ports, $plant, $id)){
			$message = $id > 0 ? "Такі дані вже існують" : "Дані вже існують";
		}elseif($id > 0){
			$set = array(); $vals = array();
			foreach($data as $k => $v){ $set[] = "`$k` = ?"; $vals[] = $v; }
			$vals[] = $id;
			$this->db->execute("UPDATE `devicetype` SET ".implode(', ', $set)." WHERE `id` = ?", $vals);
			$message = "Дані оновлено";
		}else{
			$data['plant_id'] = $plant;
			$cols = '`'.implode('`, `', array_keys($data)).'`';
			$this->db->execute("INSERT INTO `devicetype` ($cols) VALUES (".implode(',', array_fill(0, count($data), '?')).")", array_values($data));
			$message = "Дані додано";
		}

		echo json_encode(array("message"=>$message, "main"=>$this->renderList($plant)));
	}

	protected function numOr($v, $default)
	{
		$v = $this->validInputData($v);
		return $v === '' ? $default : $v;
	}

	protected function renderList($plant)
	{
		$this->tpl->assign("tableTitle", $this->tableTitle('DeviceType'));
		$this->tpl->assign("list", $this->getDeviceType($plant));
		$this->tpl->assign("tab", 'DeviceType');
		$this->tpl->assign("curPlant", $plant);
		return $this->tpl->fetch('include/settings.tpl');
	}

	function edit()
	{
		$this->requireAdmin();
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
			$id = (int)$this->validInputData($_REQUEST['id']);
			$response = $this->db->getRow("SELECT * FROM `devicetype` WHERE `id` = ?", array($id));
			if(!$response)
				$this->deny("Тип не знайдено");
			$plant = (int)$response['plant_id'];
		}else{
			$plant = (isset($_REQUEST['param']) && (int)$_REQUEST['param'] > 0) ? (int)$_REQUEST['param'] : $this->getSettingsPlant();
			$response = array('id'=>'', 'name'=>'', 'port_quantity'=>'', 'icon'=>'', 'size_w'=>'', 'size_h'=>'', 'ping'=>'', 'selectable'=>'', 'cabinet'=>'', 'browser_conf'=>'', 'description'=>'', 'color'=>'', 'plant_id'=>$plant);
		}
		$this->requireEdit($plant);

		if(isset($_REQUEST['id']) && $_REQUEST['id']!='')
			$title = 'Редагувати ( '.htmlspecialchars($response['name']).' )';
		else
			$title = 'Додати';

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addSetting');
		$this->tpl->assign("controller", 'Settings');
		$this->tpl->assign("divID", 'devicetype');
		$this->tpl->assign("icon", $this->getFontAwesome());
		$this->tpl->assign("response", $response);
		$this->tpl->display('include/modals.tpl');
	}

	function delete()
	{
		$this->requireAdmin();
		$id = (int)$this->validInputData($_REQUEST['id']);
		$tab = $this->validInputData($_REQUEST['refreshTab'], 'v');
		$plant = (int)$this->db->getOne("SELECT `plant_id` FROM `devicetype` WHERE `id` = ?", array($id));
		$this->requireEdit($plant);
		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", $this->getDelete($tab, $id));
			$main = $this->tpl->fetch('include/modals.tpl');
			echo json_encode(array("main"=>$main));
		} else {
			if($this->checkDel($id) == true){
				$this->db->execute("DELETE FROM `devicetype` WHERE `id` = ?", array($id));
				$message = "Дані видалено";
			}else
				$message = "Дані вже використовуються. Дані не видалено";

			echo json_encode(array("message"=>$message, "main"=>$this->renderList($plant)));
		}
	}

	function getDelete($tab = false, $id = false)
	{
		return htmlspecialchars((string)$this->db->getOne("SELECT `name` FROM `devicetype` WHERE `id` = ?", array((int)$id)));
	}

	// Назва + кількість портів унікальні в межах заводу
	function checkInsert($name, $ports, $plant, $id = 0)
	{
		return (int)$this->db->getOne("SELECT COUNT(`id`) FROM `devicetype` WHERE `name` = ? AND `port_quantity` = ? AND `plant_id` = ? AND `id` <> ?", array($name, (int)$ports, (int)$plant, (int)$id)) < 1;
	}

	function checkDel($id)
	{
		return (int)$this->db->getOne("SELECT COUNT(`id`) FROM `device` WHERE `device_type_id` = ?", array((int)$id)) < 1;
	}

	function getDeviceType($plant, $param = false)
	{
		$devices = array();
		foreach ((array)$this->db->getArray("SELECT * FROM `devicetype` WHERE `plant_id` = ? ORDER BY `name`", array((int)$plant)) as $d){
			if($param =='select')
				$devices[$d['id']]=$d['name'];
			else{
				$devices[$d['id']]=$d;
				unset($devices[$d['id']]['id']);
			}
		}
		return $devices;
	}
}

?>