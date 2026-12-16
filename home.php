<?php
require 'include/initHome.php';
require 'classes/AppHome.php';
$app = new AppHome();

if($app->login()){	
	$user = explode("\\", $_SERVER['REMOTE_USER']);
	$user  = $app->validInputData($user[1],'v');

	if (isset($_REQUEST['controller'])){

	
		$action = $_REQUEST['action'];		
		$controller = $_REQUEST['controller'];
		$request = $_REQUEST;
	
		unset($request[$controller],$request[$action]);
			
//		if($controller != 'App' && ( $app->checkAccess() || !$app->checkAccess() && !in_array($action, array('add','edit','delete')))) 
		if($controller != 'AppHome') 
			require 'classes/'.$controller.'.php';
		
		$app = new $controller();
		$app->$action($request);


		//$response = $this->tpl->fetch('include/response.tpl');
	}else{
		$set = 'Site';
	
		$title = "Device Map";

		$tpl->assign("title", $title);
		$tpl->assign("list", $app->getSites());
		$tpl->assign("user", $user);
		$tpl->assign("tpl_name", "home");
		$tpl->display('home.tpl');
	}	
}else {
	$tpl->display('home.tpl');
}

?>