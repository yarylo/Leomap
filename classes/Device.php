<?php
class Device extends App {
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
		
		
		// Права: редагувати можна лише пристрої заводів, якими керує користувач
		$targetFloor = isset($floorValue) ? (int)$floorValue : $curFloor;
		$plant = $this->getFloorPlant($targetFloor);
		$this->requireEdit($plant);
		$isNew = isset($_REQUEST['id']) && $_REQUEST['id']=='';
		if(!$isNew)
			$this->requireEdit($this->getFloorPlant((int)$this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array((int)$id))));

		// Пристрій можна підключити лише до пристрою того ж заводу
		$parentOk = true;
		if(isset($parent_idValue) && (int)$parent_idValue > 0)
			$parentOk = ($this->getFloorPlant((int)$this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array((int)$parent_idValue))) === $plant);

		// Тип пристрою має належати тому ж заводу
		$typeOk = true;
		if(isset($device_type_idValue) && (int)$device_type_idValue > 0)
			$typeOk = ((int)$this->db->getOne("SELECT `plant_id` FROM `devicetype` WHERE `id` = ?", array((int)$device_type_idValue)) === $plant);

		if(!$parentOk){
			$message = "Пристрій, до якого підключається, має належати тому ж заводу";
		}elseif(!$typeOk){
			$message = "Тип пристрою не належить цьому заводу";
		}elseif($isNew){
			if($this->checkInsert($nameValue, $plant)==true){
				$query = "INSERT INTO `device` (".$fields.") VALUES (".$value.")";
				
				$result = $this->db->execute($query);	
				$message = "Дані додано";

				// Якщо пристрій підключається до шафи - розміщуємо його в межах шафи на карті
				$newId = (int)$this->db->Insert_ID();
				$parentForPlace = isset($parent_idValue) ? (int)$parent_idValue : 0;
				$typeForPlace = isset($device_type_idValue) ? (int)$device_type_idValue : 0;
				if($newId > 0 && $parentForPlace > 0){
					$place = $this->getCabinetPlacement($parentForPlace, $typeForPlace, $newId);
					if($place){
						$this->db->execute("UPDATE `device` SET `left` = ?, `top` = ?, `floor` = ? WHERE `id` = ?", array($place['left'], $place['top'], $place['floor'], $newId));
						if($curFloor > 0 && $place['floor'] != $curFloor)
							$message = "Дані додано (пристрій розміщено в шафі на поверсі, де вона стоїть)";
					}
				}
			} else {
				$message = "Дані вже існують";
			}
		}else{
			if($this->checkInsert($nameValue, $plant, $id)==true){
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
		
		echo json_encode(array("message"=>$message,"main"=>$this->renderMap($curFloor)));
	}

	// Карта (шаблон map.tpl) вибраного поверху; порожня, якщо поверх недоступний користувачу
	protected function renderMap($floorId)
	{
		$floorId = (int)$floorId;
		$plant = $floorId > 0 ? $this->getFloorPlant($floorId) : 0;
		if(!$this->canSeePlant($plant))
			$floorId = 0;
		$this->tpl->assign("list", $floorId > 0 ? $this->getDevice(false, $floorId) : array());
		$this->tpl->assign("floorMap", $this->getFloorRow($floorId));
		$this->tpl->assign("canEdit", $floorId > 0 && $this->canEditPlant($plant));
		$this->tpl->assign("tab", 'Device');
		return $this->tpl->fetch('include/map.tpl');
	}
	
	function edit()
	{			
		$response = '';
		if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
			$id = (int)$this->validInputData($_REQUEST['id']);

			$response = $this->db->getRow("SELECT * FROM `device` WHERE `id` = ?", array($id));
			if(!$response)
				$this->deny("Пристрій не знайдено");
			$plant = $this->getFloorPlant($response['floor']);
		}else{
			$plant = (isset($_REQUEST['param']) && (int)$_REQUEST['param'] > 0) ? $this->getFloorPlant((int)$_REQUEST['param']) : $this->getCurrentPlant();
			$response = array('id'=>'', 'name'=>'', 'parent_id'=>'', 'ip'=>'', 'port'=>'', 'device_type_id'=>'', 'floor'=>'', 'description'=>'');
			if(isset($_REQUEST['param']) && (int)$_REQUEST['param'] > 0)
				$response['floor'] = (int)$_REQUEST['param'];
		}

		$this->requireEdit($plant);

		if(isset($_REQUEST['id']) && $_REQUEST['id']!='')
			$title = 'Редагувати ( '.$response['name'].' )';
		else
			$title = 'Додати';

		$this->tpl->assign("title", $title);
		$this->tpl->assign("form", 'addDevice');
		$this->tpl->assign("controller", 'Device');		
		$this->tpl->assign("parent_id", array(""=>"Виберіть пристрій")+$this->getDevice('select', false, $plant));		
		$this->tpl->assign("devicetype", $this->getTypeOptions($plant));		
		$this->tpl->assign("floor", $this->getFloors($plant, 'select'));
		$this->tpl->assign("divID", 'device');		
		$this->tpl->assign("response", $response);		
		$this->tpl->display('include/modals.tpl');			
	}
		
	function delete()
	{		
		$id = (int)$this->validInputData($_REQUEST['id']);
		$tab = $this->validInputData($_REQUEST['refreshTab'], 'v');
		$this->requireEdit($this->getFloorPlant((int)$this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array($id))));
		if(!isset($_REQUEST['parameter']) || $_REQUEST['parameter'] != 1){			
			$this->tpl->assign("confirm", 'confirm');
			$this->tpl->assign("ID", $this->getDelete($tab, $id));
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
			echo json_encode(array("message"=>$message,"main"=>$this->renderMap($curFloor)));
		}

	}
	
	function getDelete($tab = false, $id = false)
	{	
		$query = "SELECT `name`  FROM `device` Where `id`='".(int)$id."'";
		return $this->db->getOne($query);
	}

	// Назва пристрою має бути унікальною в межах заводу
	function checkInsert($name, $plantId, $id = false)
	{	
		$sql = "SELECT COUNT(d.`id`) FROM `device` d JOIN `floors` f ON f.`id` = d.`floor` WHERE d.`name` = ? AND f.`plant_id` = ?";
		$params = array(stripslashes($name), (int)$plantId);
		if($id > 0){
			$sql .= " AND d.`id` <> ?";
			$params[] = (int)$id;
		}
		return $this->db->getOne($sql, $params) < 1;
	}

	function checkDel($id)
	{	
		return true;
	}

	// Якщо $parentId - шафа, повертає позицію (left, top) всередині неї для нового пристрою типу $typeId
	// та поверх шафи; інакше false. Пристрої шафи розкладаються сіткою зліва направо, зверху вниз.
	function getCabinetPlacement($parentId, $typeId, $excludeId = 0)
	{
		$cab = $this->db->getRow("SELECT d.`left`, d.`top`, d.`floor`, dt.`size_w`, dt.`size_h`, dt.`cabinet` FROM `device` d LEFT JOIN `devicetype` dt ON dt.`id` = d.`device_type_id` WHERE d.`id` = ?", array((int)$parentId));
		if(!$cab || $cab['cabinet'] != 1)
			return false;

		$child = $this->db->getRow("SELECT `size_w`, `size_h` FROM `devicetype` WHERE `id` = ?", array((int)$typeId));
		$cw = ($child && $child['size_w'] > 0) ? (float)$child['size_w'] : 50;
		$ch = ($child && $child['size_h'] > 0) ? (float)$child['size_h'] : 50;
		$W  = (float)$cab['size_w'];
		$H  = (float)$cab['size_h'];
		$pad = 4; $gap = 4;

		// скільки пристроїв уже підключено до цієї шафи на тому ж поверсі (сам новий не рахується)
		$count = (int)$this->db->getOne("SELECT COUNT(`id`) FROM `device` WHERE `parent_id` = ? AND `floor` = ? AND `id` <> ?", array((int)$parentId, $cab['floor'], (int)$excludeId));

		$cols = max(1, (int)floor(($W - 2*$pad + $gap) / ($cw + $gap)));
		$rows = max(1, (int)floor(($H - 2*$pad + $gap) / ($ch + $gap)));
		$slot = $count % ($cols * $rows);   // якщо місця немає - починаємо знову з першого слоту
		$col = $slot % $cols;
		$row = (int)floor($slot / $cols);

		$left = (float)$cab['left'] + $pad + $col * ($cw + $gap);
		$top  = (float)$cab['top']  + $pad + $row * ($ch + $gap);
		return array('left'=>round($left), 'top'=>round($top), 'floor'=>(int)$cab['floor']);
	}

	// Типи пристроїв для фільтра на карті: id => назва
	function getTypeOptions($plantId = 0)
	{
		$types = array();
		foreach ((array)$this->db->getArray("SELECT `id`, `name` FROM `devicetype` WHERE `plant_id` = ? ORDER BY `name`", array((int)$plantId)) as $t){
			$types[$t['id']] = $t['name'];
		}
		return $types;
	}

	function getDevice($param = false, $floor = false, $plantId = false)
	{	
		$conds = array();
		// лише пристрої заводів, доступних користувачу
		$visible = array_map('intval', array_keys($this->getVisiblePlants()));
		$conds[] = count($visible) ? "`d`.`floor` IN (SELECT `id` FROM `floors` WHERE `plant_id` IN (".implode(',', $visible)."))" : "0 = 1";
		if($plantId !== false)
			$conds[] = "`d`.`floor` IN (SELECT `id` FROM `floors` WHERE `plant_id` = '".(int)$plantId."')";
		if($param =='select')
			$conds[] = "(`dt`.`selectable` = '1' OR `dt`.`cabinet` = '1')";
		if($floor !== false && (int)$floor > 0)
			$conds[] = "`d`.`floor` = '".(int)$floor."'";
		$where = count($conds) ? "WHERE ".implode(' AND ', $conds)." " : '';
		
		$query = "SELECT `d`.*, `dt`.`size_w`, `dt`.`size_h`, `dt`.`icon`, `dt`.`color`, `dt`.`cabinet`, `d2`.`name` as pname  FROM `device` d LEFT JOIN `devicetype` dt ON `dt`.`id` = `d`.`device_type_id` LEFT JOIN `device` d2 ON `d2`.`id` = `d`.`parent_id` ".$where."  ORDER BY `d`.`parent_id`";
		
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
			
			$id = (int)$this->validInputData($_REQUEST['id']);
			$left = (float)$this->validInputData($_REQUEST['left']);
			$top = (float)$this->validInputData($_REQUEST['top']);

			$cur = $this->db->getRow("SELECT d.`left`, d.`top`, d.`floor`, dt.`cabinet` FROM `device` d LEFT JOIN `devicetype` dt ON dt.`id` = d.`device_type_id` WHERE d.`id` = ?", array($id));
			if(!$cur)
				$this->deny("Пристрій не знайдено");
			$this->requireEdit($this->getFloorPlant((int)$cur['floor']));
			$this->db->execute("UPDATE `device` SET `left` = ?, `top` = ? WHERE `id` = ?", array($left, $top, $id));

			// Шафа (ящик): усі підключені до неї пристрої (включно з вкладеними) зсуваються разом із нею
			if($cur && $cur['cabinet'] == 1){
				$dx = $left - (float)$cur['left'];
				$dy = $top - (float)$cur['top'];
				$ids = $this->getChildrenIds($id, $cur['floor']);
				if(($dx != 0 || $dy != 0) && count($ids) > 0){
					$in = implode(',', array_map('intval', $ids));
					$this->db->execute("UPDATE `device` SET `left` = `left` + ?, `top` = `top` + ? WHERE `id` IN (".$in.")", array($dx, $dy));
				}
			}
			echo json_encode(array("ok"=>true));
		}
	}

	// id пристроїв, підключених безпосередньо до шафи $id (та вміст вкладених шаф), на тому ж поверсі
	function getChildrenIds($id, $floor)
	{
		$found = array();
		$queue = array((int)$id);
		while(count($queue) > 0){
			$in = implode(',', array_map('intval', $queue));
			$rows = $this->db->getArray("SELECT d.`id`, dt.`cabinet` FROM `device` d LEFT JOIN `devicetype` dt ON dt.`id` = d.`device_type_id` WHERE d.`parent_id` IN (".$in.") AND d.`floor` = ?", array($floor));
			$queue = array();
			foreach((array)$rows as $r){
				$cid = (int)$r['id'];
				if($cid != (int)$id && !isset($found[$cid])){
					$found[$cid] = $cid;
					if($r['cabinet'] == 1) $queue[] = $cid;
				}
			}
		}
		return array_values($found);
	}

}

?>