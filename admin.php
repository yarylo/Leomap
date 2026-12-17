<?php
// Сторінка адміністрування: користувачі та (для супер-адміна) заводи
require 'include/init.php';
require 'classes/App.php';
require 'classes/ScopedApp.php';
require 'classes/Admin.php';

if(method_exists($tpl, 'setCompileCheck')) $tpl->setCompileCheck(1); else $tpl->compile_check = true;
$tpl->assign('assetVer', max((int)@filemtime('style.css'), (int)@filemtime('assets/leomap.js')));

$admin = new Admin();

// Сторінку бачить лише супер-адмін або адмін заводу
if(!$admin->login() || !$admin->isAdmin()){
	$tpl->display('login.tpl');
	exit;
}

$admin->assignAccess($tpl);
$admin->assignAdminVars($tpl);
$tpl->assign("tab", 'Admin');
$tpl->assign("tpl_name", "admin");
$tpl->display('index.tpl');
