<?php
require 'bootstrap.php';
require 'classes/Settings.php';

$settings = new Settings();

if(!$settings->login()){
	$tpl->display('login.tpl');
	exit;
}
// Типи пристроїв окремі для кожного заводу: супер-адмін та адміни заводів
if(!$settings->isAdmin()){
	header('Location: index.php');
	exit;
}

$settings->assignMenu($tpl);
$tpl->assign("tableTitle", $settings->tableTitle('DeviceType'));
$tpl->assign("tab", 'DeviceType');
$plant = $settings->getSettingsPlant();
$tpl->assign("plants", $settings->getEditablePlants());
$tpl->assign("curPlant", $plant);
$tpl->assign("list", $settings->getDeviceType($plant));
$tpl->assign("tpl_name", "settings");
$tpl->display('index.tpl');
