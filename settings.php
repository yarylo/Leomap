<?php
require 'include/init.php';
require 'classes/App.php';
require 'classes/Settings.php';

// Шаблони завжди перевіряються на зміни, а стилі/скрипти оновлюються в браузері після кожної зміни файлу
if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));

$settings = new Settings();

if(!$settings->login()){
	$tpl->display('login.tpl');
	exit;
}

$tpl->assign("tableTitle", $settings->tableTitle('DeviceType'));
$tpl->assign("tab", 'DeviceType');
$tpl->assign("list", $settings->getDeviceType());
$tpl->assign("tpl_name", "settings");
$tpl->display('index.tpl');
