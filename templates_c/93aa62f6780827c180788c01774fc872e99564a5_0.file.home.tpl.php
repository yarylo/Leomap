<?php
/* Smarty version 3.1.44, created on 2024-11-12 08:58:51
  from 'C:\SERVER\data\htdocs\leomap\templates\home.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_6732fcab3cb327_78679435',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '93aa62f6780827c180788c01774fc872e99564a5' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\home.tpl',
      1 => 1565596162,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:include/headerHome.tpl' => 1,
    'file:include/".((string)$_smarty_tpl->tpl_vars[\'tpl_name\']->value).".tpl' => 1,
    'file:include/bottom.tpl' => 1,
  ),
),false)) {
function content_6732fcab3cb327_78679435 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender('file:include/headerHome.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>


<div class="main">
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
