<?php
require 'include/init.php';
require 'classes/App.php';
$app = new App();

// Шаблони завжди перевіряються на зміни, а стилі/скрипти оновлюються в браузері після кожної зміни файлу
if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));

if($app->login()){	
//	$user = explode("\\", $_SERVER['REMOTE_USER']);
//	$user  = $app->validInputData($user[1],'v');

	if (isset($_REQUEST['controller'])){

	
		$action = $_REQUEST['action'];		
		$controller = $_REQUEST['controller'];
		$request = $_REQUEST;
	
		unset($request[$controller],$request[$action]);
			
//		if($controller != 'App' && ( $app->checkAccess() || !$app->checkAccess() && !in_array($action, array('add','edit','delete')))) 
		if($controller != 'App') 
			require 'classes/'.$controller.'.php';
		
		$app = new $controller();
		$app->$action($request);

		//$response = $this->tpl->fetch('include/response.tpl');
	}else{
		require 'classes/Device.php';
		$device = new Device();
		$set = 'Device';
		$filters=$app->Filters($set);
		if(count($filters ?? [])>0){
			foreach($filters as $key=>$filter){
				$tpl->assign($key, array(""=>$filter[2])+$app->$filter[0]($filter[1]));				
			}
			$tpl->assign("filter", $set);
		}		
		
		$title = "Device Map";

		$subMenuTitle = "Підменю";
		$tpl->assign("title", $title);
//		$tpl->assign("menu", $app->getMenu());
//		$tpl->assign("subMenuTitle", $subMenuTitle);
//		$tpl->assign("menu", $app->getMenu());
//		$tpl->assign("subMenu", $app->getSubMenu());		
//		$tpl->assign("tableTitle", $app->tableTitle('EventHistory'));
//		$tpl->assign("tabTitle", $app->getTabTitle('EventHistory'));
//		$tpl->assign("pageno", $app->getPage());
//		$tpl->assign("totalPages", $app->totalPages('getEventHistory'));
//		$tpl->assign("filter", 'EventHistory');
		$tpl->assign("tab", 'Device');
		//$tpl->assign("cmenu", $app->getCMenu('EventHistory'));
		$tpl->assign("curUrl", $app->getUrl());
		$floors = $app->getFloors('select');
		$curFloor = $app->getCurrentFloor();
		$tpl->assign("floors", $floors);
		$tpl->assign("curFloor", $curFloor);
		$tpl->assign("floorMap", $app->getFloorRow($curFloor));
		$tpl->assign("list", $device->getDevice(false, $curFloor));
		$tpl->assign("user", $user);
		$tpl->assign("tpl_name", "map");
		$tpl->display('index.tpl');
	}	
}else {
	$tpl->display('login.tpl');
}


?>