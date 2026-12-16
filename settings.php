<?php
require 'include/init.php';
require 'classes/App.php';
require 'classes/Settings.php';

$app = new App();

// Шаблони завжди перевіряються на зміни, а стилі/скрипти оновлюються в браузері після кожної зміни файлу
if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));
$settings = new Settings();

if($app->login()){	
	$user = explode("\\", $_SERVER['REMOTE_USER']);
	$user  = $app->validInputData($user[1],'v');	

	$set = "DeviceType";
	$title = "Налаштування";
	$tpl->assign("title", $title);
//		$tpl->assign("menu", $app->getMenu());
//		$tpl->assign("subMenu", $settings->getSubMenu());
	$tpl->assign("tableTitle", $settings->tableTitle($set));
//		$tpl->assign("tabTitle", $app->getTabTitle($set));
	$tpl->assign("tab", $set);
	$tpl->assign("curUrl", $app->getUrl());
//		$tpl->assign("pageno", $app->getPage());
//		$tpl->assign("totalPages", $app->totalPages('getEvents'));
	$tpl->assign("list", $settings->getDeviceType());
	$tpl->assign("user", $user);
	$tpl->assign("tpl_name", "settings");	
	$tpl->display('index.tpl');
	
} else {
	$tpl->display('login.tpl');
}
?>