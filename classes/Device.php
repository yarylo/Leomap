<?php
class Device extends App {
	function add()
	{
		$id    = isset($_REQUEST['id']) ? (int)$this->validInputData($_REQUEST['id']) : 0;
		$isNew = $id <= 0;
		$name  = mb_substr(trim(strip_tags(isset($_REQUEST['name']) ? $_REQUEST['name'] : '')), 0, 100);
		$parent = isset($_REQUEST['parent_id']) ? (int)$this->validInputData($_REQUEST['parent_id']) : 0;
		$ip    = mb_substr(trim(strip_tags(isset($_REQUEST['ip']) ? $_REQUEST['ip'] : '')), 0, 45);
		$port  = isset($_REQUEST['port']) ? (int)$this->validInputData($_REQUEST['port']) : 0;
		$type  = isset($_REQUEST['device_type_id']) ? (int)$this->validInputData($_REQUEST['device_type_id']) : 0;
		$descr = trim(strip_tags(isset($_REQUEST['description']) ? $_REQUEST['description'] : ''));
		$curFloor = isset($_REQUEST['current_floor']) ? (int)$this->validInputData($_REQUEST['current_floor']) : 0;
		$floor = isset($_REQUEST['floor']) ? (int)$this->validInputData($_REQUEST['floor']) : 0;
		if($floor <= 0)
			$floor = $curFloor;
		if($port < 0 || $port > 65535)
			$port = 0;

		// Права: редагувати можна лише пристрої заводів, якими керує користувач
		$plant = $this->getFloorPlant($floor);
		$this->requireEdit($plant);
		if(!$isNew){
			$oldFloor = $this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array($id));
			if($oldFloor === false || $oldFloor === null)
				$this->deny("Пристрій не знайдено");
			$this->requireEdit($this->getFloorPlant((int)$oldFloor));
		}

		if($plant <= 0){
			$message = "Поверх не знайдено";
		}elseif($name === ''){
			$message = "Вкажіть назву";
		}elseif($ip !== '' && $ip !== '0' && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)){
			$message = "Некоректна IP-адреса";
		}elseif($parent > 0 && $this->getFloorPlant((int)$this->db->getOne("SELECT `floor` FROM `device` WHERE `id` = ?", array($parent))) !== $plant){
			// Пристрій можна підключити лише до пристрою того ж заводу
			$message = "Пристрій, до якого підключається, має належати тому ж заводу";
		}elseif($parent > 0 && !$isNew && ($parent === $id || $this->isDescendant($parent, $id))){
			$message = "Пристрій не можна підключити до самого себе або до свого підпорядкованого пристрою";
		}elseif($type > 0 && (int)$this->db->getOne("SELECT `plant_id` FROM `devicetype` WHERE `id` = ?", array($type)) !== $plant){
			// Тип пристрою має належати тому ж заводу
			$message = "Тип пристрою не належить цьому заводу";
		}elseif(!$this->checkInsert($name, $plant, $isNew ? false : $id)){
			$message = $isNew ? "Дані вже існують" : "Такі дані вже існують";
		}elseif($isNew){
			$this->db->execute("INSERT INTO `device` (`name`, `parent_id`, `ip`, `port`, `device_type_id`, `floor`, `description`) VALUES (?, ?, ?, ?, ?, ?, ?)",
				array($name, $parent, $ip, $port, $type, $floor, $descr));
			$message = "Дані додано";

			// Якщо пристрій підключається до шафи - розміщуємо його в межах шафи на карті
			$newId = (int)$this->db->Insert_ID();
			if($newId > 0 && $parent > 0){
				$place = $this->getCabinetPlacement($parent, $type, $newId);
				if($place){
					$this->db->execute("UPDATE `device` SET `left` = ?, `top` = ?, `floor` = ? WHERE `id` = ?", array($place['left'], $place['top'], $place['floor'], $newId));
					if($curFloor > 0 && $place['floor'] != $curFloor)
						$message = "Дані додано (пристрій розміщено в шафі на поверсі, де вона стоїть)";
				}
			}
		}else{
			$prev = $this->db->getRow("SELECT `left`, `top`, `floor`, `parent_id` FROM `device` WHERE `id` = ?", array($id));
			$this->db->execute("UPDATE `device` SET `name` = ?, `parent_id` = ?, `ip` = ?, `port` = ?, `device_type_id` = ?, `floor` = ?, `description` = ? WHERE `id` = ?",
				array($name, $parent, $ip, $port, $type, $floor, $descr, $id));
			$message = "Дані оновлено";

			// Змінено "Куди підключається" на шафу - переносимо пристрій у межі цієї шафи на карті
			if($prev && $parent > 0 && $parent !== (int)$prev['parent_id']){
				$place = $this->getCabinetPlacement($parent, $type, $id);
				if($place){
					// якщо сам пристрій - шафа, разом з ним переносяться підключені до нього пристрої
					$ownCab = (int)$this->db->getOne("SELECT `cabinet` FROM `devicetype` WHERE `id` = ?", array($type)) === 1;
					$kids = $ownCab ? $this->getChildrenIds($id, (int)$prev['floor']) : array();
					$this->db->execute("UPDATE `device` SET `left` = ?, `top` = ?, `floor` = ? WHERE `id` = ?", array($place['left'], $place['top'], $place['floor'], $id));
					if($kids){
						$in = implode(',', array_map('intval', $kids));
						$this->db->execute("UPDATE `device` SET `left` = `left` + ?, `top` = `top` + ?, `floor` = ? WHERE `id` IN (".$in.")",
							array($place['left'] - (float)$prev['left'], $place['top'] - (float)$prev['top'], $place['floor']));
					}
					if($curFloor > 0 && $place['floor'] != $curFloor)
						$message = "Дані оновлено (пристрій розміщено в шафі на поверсі, де вона стоїть)";
				}
			}
		}

		echo json_encode(array("message"=>$message,"main"=>$this->renderMap($curFloor)));
	}

	// Чи $candidate підпорядкований (прямо чи через ланцюжок) пристрою $id
	protected function isDescendant($candidate, $id)
	{
		$seen = array();
		$cur = (int)$candidate;
		while($cur > 0 && !isset($seen[$cur])){
			if($cur === (int)$id)
				return true;
			$seen[$cur] = true;
			$cur = (int)$this->db->getOne("SELECT `parent_id` FROM `device` WHERE `id` = ?", array($cur));
		}
		return false;
	}

	// Стан мережі пристроїв, тип яких має позначку ping, на вказаному поверсі: {id: true|false|null}
	// null - стан невідомий (немає IP або на сервері недоступна команда ping).
	// Результат кешується на 10 секунд, тому кілька відкритих сторінок не навантажують мережу.
	function pingStatus()
	{
		$floor = isset($_REQUEST['floor']) ? (int)$this->validInputData($_REQUEST['floor']) : 0;
		$status = array();
		if($floor > 0 && $this->canSeePlant($this->getFloorPlant($floor))){
			$ips = array();
			foreach((array)$this->db->getArray("SELECT d.`id`, d.`ip` FROM `device` d JOIN `devicetype` dt ON dt.`id` = d.`device_type_id` WHERE dt.`ping` = 1 AND d.`floor` = ? ORDER BY d.`id` LIMIT 300", array($floor)) as $r){
				$ip = trim($r['ip']);
				if($ip !== '' && $ip !== '0' && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4))
					$ips[(int)$r['id']] = $ip;
				else
					$status[(int)$r['id']] = null;
			}
			$res = $this->pingMany(array_unique($ips));
			foreach($ips as $id => $ip)
				$status[$id] = isset($res[$ip]) ? $res[$ip] : null;
		}
		echo json_encode(array("status"=>$status, "time"=>time()));
	}

	// Паралельний ping списку IPv4-адрес (з кешем). Повертає ip => true|false|null
	protected function pingMany($ips)
	{
		$result = array();
		$run = array();
		$dir = sys_get_temp_dir();
		$win = (PHP_OS_FAMILY === 'Windows');
		foreach($ips as $ip){
			$cache = $dir.DIRECTORY_SEPARATOR.'leomap_ping_'.md5($ip).'.json';
			$c = is_file($cache) ? json_decode((string)@file_get_contents($cache), true) : null;
			if(is_array($c) && isset($c['t']) && $c['t'] > time() - 10){
				$result[$ip] = $c['ok'];
				continue;
			}
			if(!function_exists('proc_open')){
				$result[$ip] = null;
				continue;
			}
			$cmd = $win ? 'ping -n 1 -w 1000 '.escapeshellarg($ip) : 'ping -c 1 -W 1 '.escapeshellarg($ip);
			$p = @proc_open($cmd, array(1=>array('pipe','w'), 2=>array('pipe','w')), $pipes);
			if(!is_resource($p)){
				$result[$ip] = null;
				continue;
			}
			stream_set_blocking($pipes[1], false);
			stream_set_blocking($pipes[2], false);
			$run[$ip] = array('p'=>$p, 'pipes'=>$pipes, 'out'=>'', 'cache'=>$cache);
		}
		$deadline = microtime(true) + 4;
		while($run && microtime(true) < $deadline){
			foreach($run as $ip => &$r){
				$r['out'] .= stream_get_contents($r['pipes'][1]);
				$st = proc_get_status($r['p']);
				if(!$st['running']){
					$r['out'] .= stream_get_contents($r['pipes'][1]);
					$code = $st['exitcode'];
					fclose($r['pipes'][1]); fclose($r['pipes'][2]); proc_close($r['p']);
					if($code === 126 || $code === 127)
						$ok = null;						// команди ping немає на сервері
					elseif($win)
						$ok = ($code === 0 && stripos($r['out'], 'TTL=') !== false);
					else
						$ok = ($code === 0);
					$result[$ip] = $ok;
					if($ok !== null)
						@file_put_contents($r['cache'], json_encode(array('t'=>time(), 'ok'=>$ok)));
					unset($run[$ip]);
				}
			}
			unset($r);
			if($run) usleep(50000);
		}
		foreach($run as $ip => $r){		// не встигли - вважаємо недоступними
			proc_terminate($r['p']);
			fclose($r['pipes'][1]); fclose($r['pipes'][2]); proc_close($r['p']);
			$result[$ip] = false;
		}
		return $result;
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
			$title = 'Редагувати ( '.htmlspecialchars($response['name']).' )';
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
				$message = "До пристрою підключені інші пристрої. Спочатку видаліть або перепідключіть їх";
			
			$curFloor = isset($_REQUEST['current_floor']) ? (int)$this->validInputData($_REQUEST['current_floor']) : 0;
			echo json_encode(array("message"=>$message,"main"=>$this->renderMap($curFloor)));
		}

	}
	
	function getDelete($tab = false, $id = false)
	{	
		$query = "SELECT `name`  FROM `device` Where `id`='".(int)$id."'";
		return htmlspecialchars((string)$this->db->getOne($query));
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
		return (int)$this->db->getOne("SELECT COUNT(`id`) FROM `device` WHERE `parent_id` = ?", array((int)$id)) < 1;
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
		
		$query = "SELECT `d`.*, `dt`.`size_w`, `dt`.`size_h`, `dt`.`icon`, `dt`.`color`, `dt`.`cabinet`, `dt`.`ping`, `d2`.`name` as pname  FROM `device` d LEFT JOIN `devicetype` dt ON `dt`.`id` = `d`.`device_type_id` LEFT JOIN `device` d2 ON `d2`.`id` = `d`.`parent_id` ".$where."  ORDER BY `d`.`parent_id`";
		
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