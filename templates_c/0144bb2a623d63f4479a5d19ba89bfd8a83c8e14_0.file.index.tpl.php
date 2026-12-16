<?php
/* Smarty version 3.1.44, created on 2024-11-13 12:25:45
  from 'C:\SERVER\data\htdocs\leomap\templates\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_67347ea90a9160_01227790',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0144bb2a623d63f4479a5d19ba89bfd8a83c8e14' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\index.tpl',
      1 => 1731493542,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:include/header.tpl' => 1,
    'file:include/".((string)$_smarty_tpl->tpl_vars[\'tpl_name\']->value).".tpl' => 1,
    'file:include/bottom.tpl' => 1,
  ),
),false)) {
function content_67347ea90a9160_01227790 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender('file:include/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>


<div class="main">
	<div class="controll">
	<span class="user"><?php echo (defined('USER') ? constant('USER') : null);?>
</span>
	<a href="/leomap/">Home</a> | <a href="/leomap/settings.php">Settings</a>
	<div class="col-md-2 row">
		<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Device','<?php echo $_smarty_tpl->tpl_vars['tab']->value;?>
','')"><i class="fa fa-plus"></i> Додати пристрій</button>
	</div>
		<div id="controll">
			<button id="lock" >LOCK</button>
			<button id="unlock" >UNLOCK</button>

			<br/>
			<button id="zplus" >+</button>
			<button id="zminus" >-</button>
		</div>
	</div>
	<div class="scroll">
		<div id="scroll" class="dragscroll">
			<?php if ((isset($_smarty_tpl->tpl_vars['tpl_name']->value))) {?>
				<?php $_smarty_tpl->_subTemplateRender("file:include/".((string)$_smarty_tpl->tpl_vars['tpl_name']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
			<?php }?>
		</div>
	</div>
</div>
<div class="modal fade" id="addEdit" tabindex="-1" role="dialog" aria-labelledby="addEdit" aria-hidden="true"></div>
<div id="contMenu" style="display:none"></div>
<div id="messageContainer" style="display:none">
	<div id="message"></div>
</div>
<?php $_smarty_tpl->_subTemplateRender('file:include/bottom.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
