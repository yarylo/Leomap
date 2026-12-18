<?php
require 'bootstrap.php';
require 'classes/Admin.php';

$app = new Admin();

if(!$app->login()){
	$tpl->display('login.tpl');
	exit;
}
// Сторінка доступна супер-адміну та адміну заводу
if(!$app->isAdmin()){
	header('Location: index.php');
	exit;
}

$app->assignMenu($tpl);
$app->assignAdmin($tpl);
$tpl->assign("tpl_name", "admin");
$tpl->display('index.tpl');
