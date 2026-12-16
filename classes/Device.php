<?php
class Device extends App {
	function getSubMenu()
	{	
		$subMenu = array(
			"#Events"=>"<i class='fa fa-calendar-minus-o'></i> Типи подій",
			);			
		return $subMenu;
	}
	
	function tableTitle($part="DeviceType")
	{	
		$tableTitle = array(
			"DeviceType"=>array("№"=>"55px",	"Назва"=>"360px", "Кількість портів"=>"160px", "Опис"=>"")
		);
		return $tableTitle[$part];
	}
	
	function add()
	{
		$id = $this->validInputData($_REQUEST['id']);
		$fields = 'name';
		$nameValue = $this->validInputData($_REQUEST['name'],'v');
		$value = "'".$nameValue."'";

		if(isset($_REQUEST['parent_id'])){
			$fields .= ', parent_id';
			$parent_idValue = $this->validInputData($_REQUEST['parent_id']); 
			
			if($parent_idValue == '')
				$parent_idValue = "0";
			$value .= ",'".$parent_idValue."'";
		}
		
		if(isset($_REQUEST['ip'])){
			$fields .= ', ip';
			$ipValue = $this->validInputData($_REQUEST['ip']); 
			$value .= ",'".$ipValue."'";
		}
		
		if(isset($_REQUEST['port'])){
			$fields .= ', port';
			$portValue = $this->validInputData($_REQUEST['ip']); 
			
			if($portValue == '')
				$portValue = "0";
			$value .= ",'".$portValue."'";
		}
		
		if(isset($_REQUEST['device_type_id'])){
			$fields .= ', device_type_id';
			$device_type_idValue = $this->validInputData($_REQUEST['device_type_id']); 
			
			if($device_type_idValue == '')
				$device_type_idValue = "0";
			$value .= ",'".$device_type_idValue."'";
		}
		
		$curFloor = isset($_REQUEST['current_floor']) ? (int)$this->validInputData($_REQUEST['current_floor']) : 0;

		if(isset($_REQUEST['floor'])){
			$fields .= ', floor';
			$floorValue = $this->validInputData($_REQUEST['floor']); 
			
			if($floorValue == '')
				$floorValue = ($curFloor > 0) ? $curFloor : "1";
			$value .= ",'".$floorValue."'";
		}
		
		if(isset($_REQUEST['description'])){
			$fields .= ', description';
			$descriptionValue = $this->validInputData($_REQUEST['description'],'v'); 
			$value .= ",'".$descriptionValue."'";
		}
		
		
		if(isset($_REQUEST['id']) && $_REQUEST['id']==''){
			if($this->checkInsert($nameValue)==true){
				$query = "INSERT INTO `device` (".$fields.") VALUES (".$value.")";
				
				$result = $this->db->execute($query);	
				$message = "Дані додано";
			} else {
				$message = "Дані вже існують";
			}
		}else{
			if($this->checkInsert($nameValue, $id)==true){
				$query = "UPDATE `device` SET 
									`name` = '".$nameValue."', 
									`parent_id` = '".$parent_idValue."', 
									`ip` = '".$ipValue."', 
									`device_type_id` = '".$device_type_idValue."', 
									`floor` = '".$floorValue."', 
									`description` = '".$descriptionValue."' 
						 WHERE id = '".$id."'";		
		
				$this->db->execute($query);
				$message = "Дані оновлено";
			} else {
				$message = "Такі дані вже існують";
				
			}

		}
		
		$this->tpl->assign("tableTitle", $this->tableTitle('Device'));	
		$this->tpl->assign("list", $this->getDevice(false, $curFloor));
		$this->tpl->assign("floorMap", $this->getFloorRow($curFloor));
		$this->tpl->assign("tab", 'Device');
		$main = $this->tpl->fetch('include/map.tpl');
		echo json_encode(array("message"=>$message,"main"=>$main));
	}
	
	function edit()
	{			
		require 'classes/Settings.php';
		$devicetype = new Settings();
		$response = '';
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
			$id = $this->validInputData($_REQUEST['id']);

			$query="SELECT * FROM `device` WHERE id = ".$id;
			$response = $this->db->getRow($query);
		}else{
			$response = array('id'=>'', 'name'=>'', 'parent_id'=>'', 'ip'=>'', 'port'=>'', 'device_type_id'=>'', 'floor'=>'', 'description'=>'');
			if(isset($_REQUEST['param']) && (int)$_REQUEST['param'] > 0)
				$response['floor'] = (int)$_REQUEST['param'];
		}

		if(isset($_REQUEST['id']) && $_REQUEST['id']!='')
			$title = 'Редагувати ( '.$response['name'].' )';
		else
			$title = 'Додати';

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addDevice');
		$this->tpl->assign("controller", 'Device');		
		$this->tpl->assign("parent_id", array(""=>"Виберіть пристрій")+$this->getDevice('select'));		
		$this->tpl->assign("devicetype", $devicetype->getDeviceType('select'));		
		$this->tpl->assign("floor", $this->getFloors('select'));
		$this->tpl->assign("divID", 'device');		
		$this->tpl->assign("response", $response);		
		$this->tpl->display('include/modals.tpl');			
	}
		
	function delete()
	{		
		$id = $this->validInputData($_REQUEST['id']);
		$tab = $this->validInputData($_REQUEST['refreshTab'], 'v');
		$get = 'get'.$tab;
		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){			
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", $this->getDelete($tab, $id));
//			$this->tpl->display('include/modals.tpl');
			$main = $this->tpl->fetch('include/modals.tpl');
			echo json_encode(array("main"=>$main));
		} else {
			$query = "DELETE FROM `device` WHERE `id`='".$id."'";
			
			if($this->checkDel($id) == true){
				$this->db->execute($query);	
				$message = "Дані видалено";
			}else
				$message = "Дані вже використовуються. Дані не видалено";
			
			$curFloor = isset($_REQUEST['current_floor']) ? (int)$this->validInputData($_REQUEST['current_floor']) : 0;
			$this->tpl->assign("list", $this->getDevice(false, $curFloor));
			$this->tpl->assign("floorMap", $this->getFloorRow($curFloor));
			$this->tpl->assign("tab", 'Device');
			$main = $this->tpl->fetch('include/map.tpl');
			echo json_encode(array("message"=>$message,"main"=>$main));
		}

	}
	
	function getDelete($tab = false, $id = false)
	{	
		$query = "SELECT `name`  FROM `device` Where `id`='".(int)$id."'";
		return $this->db->getOne($query);
	}

	function checkInsert($name, $id = false)
	{	
		$where = '';
		if($id>0)
			$where = " AND `id` <> '".$id."'";
		$query = "SELECT COUNT(`id`) FROM `device` WHERE (`name` like '".$name."') ".$where;				
		if($this->db->getOne($query)>=1)				
			return false;
		else
			return true;
	}

	function checkDel($id)
	{	
		return true;
	}

	function getDevice($param = false, $floor = false)
	{	
		$conds = array();
		if($param =='select')
			$conds[] = "`dt`.`selectable` = '1'";
		if($floor !== false && (int)$floor > 0)
			$conds[] = "`d`.`floor` = '".(int)$floor."'";
		$where = count($conds) ? "WHERE ".implode(' AND ', $conds)." " : '';
		
		$query = "SELECT `d`.*, `dt`.`size_w`, `dt`.`size_h`, `dt`.`icon`, `dt`.`color`, `d2`.`name` as pname  FROM `device` d LEFT JOIN `devicetype` dt ON `dt`.`id` = `d`.`device_type_id` LEFT JOIN `device` d2 ON `d2`.`id` = `d`.`parent_id` ".$where."  ORDER BY `d`.`parent_id`";
		
		if($param == 'query_only'){
			return $query;
			exit();
		}
		
		$devices = array();
		foreach ($this->db->getArray($query) as $d){
			if($param =='select')
				$devices[$d['id']]=(empty($d['pname']))? $d['name'] : $d['name'].'('.$d['pname'].')';
			else{
				$devices[$d['id']]=$d;
				unset($devices[$d['id']]['id']);
			}
		}
		return $devices;
	}
	
	function setDevicePosition()
	{
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
			
			$id = $this->validInputData($_REQUEST['id']);
			$left = $this->validInputData($_REQUEST['left']);
			$top = $this->validInputData($_REQUEST['top']);
			$query = "UPDATE `device` SET `left` = '".$left."', `top` = '".$top."' WHERE id = '".$id."'";		
			$this->db->execute($query);
			echo $query;
		}
	}

/*	
	function setDeviceSize()
	{
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){			
			$id = $this->validInputData($_REQUEST['id']);
			$width = $this->validInputData($_REQUEST['width']);
			$height = $this->validInputData($_REQUEST['height']);
			$query = "UPDATE `device` SET `width` = '".$width."', `height` = '".$height."' WHERE id = '".$id."'";		
			$this->db->execute($query);
		}
	}
*/	
}

?>