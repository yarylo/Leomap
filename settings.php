<?php
require 'bootstrap.php';
require 'classes/Settings.php';

$settings = new Settings();

if(!$settings->login()){
	$tpl->display('login.tpl');
	exit;
}
// Типи пристроїв спільні для всіх заводів - редагує лише супер-адмін
if(!$settings->isSuper()){
	header('Location: index.php');
	exit;
}

$settings->assignMenu($tpl);
$tpl->assign("tableTitle", $settings->tableTitle('DeviceType'));
$tpl->assign("tab", 'DeviceType');
$tpl->assign("list", $settings->getDeviceType());
$tpl->assign("tpl_name", "settings");
$tpl->display('index.tpl');
