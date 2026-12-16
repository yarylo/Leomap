<?php
class Settings extends App {
	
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
			"DeviceType"=>array("№"=>"55px",	"Name"=>"360px", "Ports"=>"50px", "Description"=>"", "Icon"=>"40px", "Width"=>"30px", "Height"=>"30px", "Ping"=>"20px", "Browser Conf"=>"150px", "Selectable"=>"20px", "Cabinet"=>"20px")
		);
		return $tableTitle[$part];
	}
	
	function add()
	{
		$id = $this->validInputData($_REQUEST['id']);
		$fields = 'name';
		$nameValue = $this->validInputData($_REQUEST['name'],'v');
		$value = "'".$nameValue."'";

		if(isset($_REQUEST['port_quantity'])){
			$fields .= ', port_quantity';
			$port_quantityValue = $this->validInputData($_REQUEST['port_quantity']); 
			
			if($port_quantityValue == '')
				$port_quantityValue = "0";
			$value .= ','.$port_quantityValue;
		}
		
		if(isset($_REQUEST['icon'])){
			$fields .= ', icon';
			$iconValue = $this->validInputData($_REQUEST['icon'],'v'); 
			$value .= ",'".$iconValue."'";
		}
		
		if(isset($_REQUEST['size_w'])){
			$fields .= ', size_w';
			$size_wValue = $this->validInputData($_REQUEST['size_w']); 
			
			if($size_wValue == '')
				$size_wValue = "50";
			$value .= ','.$size_wValue;
		}
		
		if(isset($_REQUEST['size_h'])){
			$fields .= ', size_h';
			$size_hValue = $this->validInputData($_REQUEST['size_h']); 
			
			if($size_hValue == '')
				$size_hValue = "50";
			$value .= ','.$size_hValue;
		}
		
		if(isset($_REQUEST['ping'])){
			$fields .= ', ping';
			$pingValue = $this->validInputData($_REQUEST['ping']); 
			if($pingValue =='')
				$pingValue = '0';
			$value .= ','.$pingValue;
		}
		
		if(isset($_REQUEST['cabinet'])){
			$fields .= ', cabinet';
			$cabinetValue = $this->validInputData($_REQUEST['cabinet']); 
			if($cabinetValue =='')
				$cabinetValue = '0';
			$value .= ','.$cabinetValue;
		}
		
		if(isset($_REQUEST['selectable'])){
			$fields .= ', selectable';
			$selectableValue = $this->validInputData($_REQUEST['selectable']); 
			if($selectableValue =='')
				$selectableValue = '0';
			$value .= ','.$selectableValue;
		}
		if(isset($_REQUEST['browser_conf'])){
			$fields .= ', browser_conf';
			$browser_confValue = $this->validInputData($_REQUEST['browser_conf']); 
			if($browser_confValue =='')
				$browser_confValue = '0';
			$value .= ','.$browser_confValue;
		}
		
		if(isset($_REQUEST['description'])){
			$fields .= ', description';
			$descriptionValue = $this->validInputData($_REQUEST['description'],'v'); 
			$value .= ",'".$descriptionValue."'";
		}
		
		if(isset($_REQUEST['color'])){
			$fields .= ', color';
			$colorValue = $this->validInputData($_REQUEST['color'],'v'); 
			$value .= ",'".$colorValue."'";
			$color = '';
			$color = ", color='".$colorValue."'";
		}
		
		if(isset($_REQUEST['id']) && $_REQUEST['id']==''){
			if($this->checkInsert($nameValue, $port_quantityValue)==true){
				$query = "INSERT INTO `devicetype` (".$fields.") VALUES (".$value.")";
				
				$result = $this->db->execute($query);	
				$message = "Дані додано";				
			} else {
				$message = "Дані вже існують";
			}
		}else{
			if($this->checkInsert($nameValue, $port_quantityValue, $id)==true){
				$query = "UPDATE `devicetype` SET name = '".$nameValue."', `port_quantity` = '".$port_quantityValue."', `icon` = '".$iconValue."', `size_w` = '".$size_wValue."', `size_h` = '".$size_hValue."', `ping` = '".$pingValue."', `browser_conf` = '".$browser_confValue."', `selectable` = '".$selectableValue."', `cabinet` = '".$cabinetValue."', `description` = '".$descriptionValue."' ".$color." WHERE id = '".$id."'";		
		
				$this->db->execute($query);
				$message = "Дані оновлено";
			} else {
				$message = "Такі дані вже існують";
				
			}
		}
//		$message = $query;

		$this->tpl->assign("tableTitle", $this->tableTitle('DeviceType'));	
//		$this->tpl->assign("pageno", $this->getPage());
//		$this->tpl->assign("totalPages", $this->totalPages($get));		
		$this->tpl->assign("list", $this->getDeviceType());			
		$this->tpl->assign("tab", 'DeviceType');
		$this->tpl->assign("tabTitle", '');
		$main = $this->tpl->fetch('include/settings.tpl');
		echo json_encode(array("message"=>$message,"main"=>$main));
	}
	
	function edit()
	{			
		$response = '';
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
			$id = $this->validInputData($_REQUEST['id']);

			$query="SELECT * FROM `devicetype` WHERE id = ".$id;
			$response = $this->db->getRow($query);
		}else{
			$response = array('id'=>'', 'name'=>'', 'port_quantity'=>'', 'icon'=>'', 'size_w'=>'', 'size_h'=>'', 'ping'=>'', 'selectable'=>'', 'cabinet'=>'', 'browser_conf'=>'', 'description'=>'', 'color'=>'');
		}

		if(isset($_REQUEST['id']) && $_REQUEST['id']!='')
			$title = 'Редагувати ( '.$response['name'].' )';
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
			$query = "DELETE FROM `devicetype` WHERE `id`='".$id."'";
			
			if($this->checkDel($id) == true){
				$this->db->execute($query);	
				$message = "Дані видалено";
			}else
				$message = "Дані вже використовуються. Дані не видалено";
			
			$this->tpl->assign("tableTitle", $this->tableTitle('DeviceType'));	
//			$this->tpl->assign("tabTitle", parent::getTabTitle($tab));	
//			$this->tpl->assign("tab", $tab);
//			$this->tpl->assign("pageno", $this->getPage());
//			$this->tpl->assign("totalPages", $this->totalPages($get));
			$this->tpl->assign("list", $this->getDeviceType());			
		$this->tpl->assign("tab", 'DeviceType');
		$this->tpl->assign("tabTitle", '');
//			$this->tpl->display('include/settings.tpl');
			$main = $this->tpl->fetch('include/settings.tpl');
			echo json_encode(array("message"=>$message,"main"=>$main));
		}

	}
	
	function getDelete($tab = false, $id = false)
	{	
		$query = "SELECT `name`  FROM `devicetype` Where `id`='".$id."'";
		return $this->db->getOne($query);
	}

	function checkInsert($name, $a, $id = false)
	{	
		$where = '';
		if($id>0)
			$where = " AND `id` <> '".$id."'";
		$query = "SELECT COUNT(`id`) FROM `devicetype` WHERE (`name` like '".$name."') AND `port_quantity` ='".$a."' ".$where;				
		if($this->db->getOne($query)>=1)				
			return false;
		else
			return true;
	}

	function checkDel($id)
	{	
		$query = "SELECT COUNT(d.id) FROM `device` d LEFT JOIN `devicetype` dt ON `d`.`device_type_id` = `dt`.`id` WHERE `dt`.`id`='".$id."'";
		if($this->db->getOne($query)>=1)				
			return false;
		else
			return true;
	}

	function getDeviceType($param = false)
	{		
		$query = "SELECT * FROM `devicetype` ORDER BY `name`";	
		
		if($param == 'query_only'){
			return $query;
			exit();
		}
		
		$devices = array();
		foreach ($this->db->getArray($query) as $d){
			if($param =='select')
				$devices[$d['id']]=$d['name'];
			else{
				$devices[$d['id']]=$d;
				unset($devices[$d['id']]['id']);
			}
		}
		return $devices;
		
		$devices = array();
		foreach ($this->db->getArray($query) as $d){
			$devices[$d['id']]=$d;
			unset($devices[$d['id']]['id']);
		}
		return $devices;
		
		
		
	}
}

?>