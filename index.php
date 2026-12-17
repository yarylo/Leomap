<?php
require 'include/init.php';
require 'classes/App.php';
require 'classes/ScopedApp.php';

// Шаблони завжди перевіряються на зміни, а стилі/скрипти оновлюються в браузері після кожної зміни файлу
if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));

// Ім'я контролера та дії потрапляють у require/виклик методу, тому приймаємо їх лише зі списків
$controllers = array('Device', 'Settings', 'Floor', 'Admin', 'Factory');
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
	// Роль користувача дозволяє цю дію? (права на конкретний завод перевіряються всередині контролера)
	if(!$app->canDo($action)){
		http_response_code(403);
		exit;
	}
	$app->$action();
	exit;
}

// Головна сторінка: карта вибраного поверху вибраного заводу
$app->assignAccess($tpl);
$curFloor = $app->getCurrentFloor();
$tpl->assign("tab", 'Device');
$tpl->assign("floors", $app->getFloors('select'));
$tpl->assign("curFloor", $curFloor);
$tpl->assign("typeOptions", array(""=>"Усі типи")+$app->getTypeOptions());
$tpl->assign("floorMap", $app->getFloorRow($curFloor));
$tpl->assign("list", $app->getDevice(false, $curFloor));
$tpl->assign("tpl_name", "map");
$tpl->display('index.tpl');
