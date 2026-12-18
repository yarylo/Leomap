<?php
require 'bootstrap.php';

// Ім'я контролера та дії потрапляють у require/виклик методу, тому приймаємо їх лише зі списків
$controllers = array('Device', 'Settings', 'Floor', 'User', 'Plant');
$actions     = array('add', 'edit', 'delete', 'setDevicePosition');

$controller = isset($_REQUEST['controller']) ? $_REQUEST['controller'] : 'Device';
if(!in_array($controller, $controllers, true)){
	http_response_code(400);
	exit;
}
require 'classes/'.$controller.'.php';
$app = new $controller();

if(!$app->login()){
	$tpl->display('login.tpl');
	exit;
}

// AJAX-виклик дії контролера
if(isset($_REQUEST['controller'])){
	$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
	if(!in_array($action, $actions, true) || !method_exists($app, $action)){
		http_response_code(400);
		exit;
	}
	$app->$action();
	exit;
}

// Головна сторінка: карта вибраного поверху вибраного заводу
$plant    = $app->getCurrentPlant();
$curFloor = $plant ? $app->getCurrentFloor($plant) : 0;
$app->assignMenu($tpl);
$tpl->assign("tab", 'Device');
$tpl->assign("plants", $app->getVisiblePlants());
$tpl->assign("curPlant", $plant);
$tpl->assign("canEdit", $app->canEditPlant($plant));
$tpl->assign("floors", $app->getFloors($plant, 'select'));
$tpl->assign("curFloor", $curFloor);
$tpl->assign("typeOptions", array(""=>"Усі типи")+$app->getTypeOptions($plant));
$tpl->assign('pingJson', json_encode($app->getPingDevices($plant), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE));
$tpl->assign("floorMap", $app->getFloorRow($curFloor));
$tpl->assign("list", $curFloor ? $app->getDevice(false, $curFloor) : array());
$tpl->assign("tpl_name", "map");
$tpl->display('index.tpl');
