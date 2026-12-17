<?php
require 'include/init.php';
require 'classes/App.php';
require 'classes/Users.php';

// Шаблони завжди перевіряються на зміни, а стилі/скрипти оновлюються в браузері після кожної зміни файлу
if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));

$users = new Users();

if(!$users->login()){
	$tpl->display('login.tpl');
	exit;
}

$tpl->assign("tableTitle", $users->tableTitle());
$tpl->assign("tab", 'Users');
$tpl->assign("list", $users->getUsers());
$tpl->assign("tpl_name", "users");
$tpl->display('index.tpl');
