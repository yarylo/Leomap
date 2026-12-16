<?php
/* Smarty version 3.1.44, created on 2023-07-18 07:37:08
  from 'C:\SERVER\data\htdocs\leomap\templates\login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_64b616f4e75c22_38700407',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '188d2a8f0835bfa63ca5b7eadb2aa70e03bbf710' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\login.tpl',
      1 => 1557729780,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:include/bottom.tpl' => 1,
  ),
),false)) {
function content_64b616f4e75c22_38700407 (Smarty_Internal_Template $_smarty_tpl) {
?><!doctype html>
<html>
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=10">
<link type="image/png" rel="icon" href="favicon.png" />
<link rel="stylesheet" href="/libs/bootstrap/bootstrap.min.css"  crossorigin="anonymous">
<link rel="stylesheet" href="style.css"  crossorigin="anonymous">
<?php echo '<script'; ?>
 src="/libs/jquery/jquery-3.3.1.js" crossorigin="anonymous"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="/libs/bootstrap/bootstrap.min.js" crossorigin="anonymous"><?php echo '</script'; ?>
>
</head>
<body>


<div class="main">
	<div class="row header">
		<div class="col-md-2 logo">			
		</div>
		<div class="col-md-10 darkblue">			
			<div class="col-md-12">
				<div class="title">Human Resource Manager</div>				
			</div>			
		</div>		
	</div>
	<div class="col-md-12 no-permision">		
		У Вас немає доступу для перегляду цієї сторінки!
	</div>
</div>
<div class="copyright">LEONI Wiring Systems UA Kolomyya <div class="support">Support service <a href="mailto:yaroslav.hymanyk@leoni.com" target="_top">yaroslav.hymanyk@leoni.com</a> | tel.<a href="tel:80854402">4402</a></div></div>

<?php $_smarty_tpl->_subTemplateRender('file:include/bottom.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
