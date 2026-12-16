<?php
/* Smarty version 3.1.44, created on 2024-11-14 10:01:32
  from 'C:\SERVER\data\htdocs\leomap\templates\include\map.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_6735ae5c171b83_78772793',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebcdec52335fe1070faedf4a2987a0073a85ec56' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\include\\map.tpl',
      1 => 1731571290,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6735ae5c171b83_78772793 (Smarty_Internal_Template $_smarty_tpl) {
?><div class='zoomable' data-width="3277" data-height="2892">
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['list']->value, 'item', false, 'k');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>		
	<div class="droppable lock ui-widget-content menuContext" style="width:<?php echo $_smarty_tpl->tpl_vars['item']->value['size_w'];?>
px;height:<?php echo $_smarty_tpl->tpl_vars['item']->value['size_h'];?>
px;left:<?php echo $_smarty_tpl->tpl_vars['item']->value['left'];?>
px;top:<?php echo $_smarty_tpl->tpl_vars['item']->value['top'];?>
px; font-size:15.5px; color:<?php echo $_smarty_tpl->tpl_vars['item']->value['color'];?>
; border: 2px solid <?php echo $_smarty_tpl->tpl_vars['item']->value['color'];?>
;" data-lock="lock" data-unlock="unlock" data-del="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" data-edit="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" data-controller="Device" data-action="<?php echo $_smarty_tpl->tpl_vars['tab']->value;?>
" id="el<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
"  title="<?php echo $_smarty_tpl->tpl_vars['item']->value['name'];?>
">
		
		<i class="fa <?php echo $_smarty_tpl->tpl_vars['item']->value['icon'];?>
"></i>
	</div>
<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</div>
<?php }
}
