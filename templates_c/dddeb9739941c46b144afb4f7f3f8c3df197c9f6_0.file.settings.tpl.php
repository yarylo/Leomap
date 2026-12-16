<?php
/* Smarty version 3.1.44, created on 2025-06-30 10:50:11
  from 'C:\SERVER\data\htdocs\leomap\templates\include\settings.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_686241b3284256_46003697',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dddeb9739941c46b144afb4f7f3f8c3df197c9f6' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\include\\settings.tpl',
      1 => 1751269807,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:include/filters/".((string)$_smarty_tpl->tpl_vars[\'filter\']->value).".tpl' => 1,
  ),
),false)) {
function content_686241b3284256_46003697 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="col-md-3 row tabTitle">
	<?php echo $_smarty_tpl->tpl_vars['tabTitle']->value;?>

</div>

<div class="col-md-7 row">
<?php if ((isset($_smarty_tpl->tpl_vars['filter']->value))) {?>
	<?php $_smarty_tpl->_subTemplateRender("file:include/filters/".((string)$_smarty_tpl->tpl_vars['filter']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}?>
</div>

<div class="col-md-2 row">
	<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Settings','<?php echo $_smarty_tpl->tpl_vars['tab']->value;?>
','')"><i class="fa fa-plus"></i> Додати</button>
</div>

<div class="col-md-12 row">
	<div class="table">
		<div class="table-row header blue">
			<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['tableTitle']->value, 'width', false, 'item');
$_smarty_tpl->tpl_vars['width']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['item']->value => $_smarty_tpl->tpl_vars['width']->value) {
$_smarty_tpl->tpl_vars['width']->do_else = false;
?>		
				<div class="cell" style="width:<?php echo $_smarty_tpl->tpl_vars['width']->value;?>
">
					<?php echo $_smarty_tpl->tpl_vars['item']->value;?>

				</div>
			<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
		</div>	
		<?php $_smarty_tpl->_assignInScope('i', 1);?>
		<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['list']->value, 'v', false, 'k');
$_smarty_tpl->tpl_vars['v']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->do_else = false;
?>
		<div class="table-row menuContext"  data-edit="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" data-del="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" data-controller="Settings" data-action="<?php echo $_smarty_tpl->tpl_vars['tab']->value;?>
">
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['i']->value;?>

			</div>
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>

			</div>
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['v']->value['port_quantity'];?>

			</div>
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['v']->value['description'];?>

			</div>
			<div class="cell" style="color: <?php echo $_smarty_tpl->tpl_vars['v']->value['color'];?>
">
				<i class="fa <?php echo $_smarty_tpl->tpl_vars['v']->value['icon'];?>
"></i>
			</div>
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['v']->value['size_w'];?>

			</div>
			<div class="cell">
				<?php echo $_smarty_tpl->tpl_vars['v']->value['size_h'];?>

			</div>
			<div class="cell">
				<input name="ping" type="checkbox" id=ping class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['v']->value['ping'] == "1") {?>checked<?php }?> disabled/>
			</div>
			<div class="cell">
				<input name="browser_conf" type="checkbox" id=ping class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['v']->value['browser_conf'] == "1") {?>checked<?php }?> disabled/>
			</div>
			<div class="cell">
				<input name="selectable" type="checkbox" id=selectable class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['v']->value['selectable'] == "1") {?>checked<?php }?> disabled/>
			</div>
			
		</div> 
		<?php $_smarty_tpl->_assignInScope('i', $_smarty_tpl->tpl_vars['i']->value+1);?>
		<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>   
	</div>
</div>
<?php }
}
