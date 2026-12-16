<?php
/* Smarty version 3.1.44, created on 2023-07-18 07:45:29
  from 'C:\SERVER\data\htdocs\leomap\templates\include\forms\addDevice.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_64b618e9b55a99_55247536',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9004f67b4da2b43c78f0d9ed69bd8637679f7891' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\include\\forms\\addDevice.tpl',
      1 => 1555935139,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64b618e9b55a99_55247536 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\SERVER\\data\\htdocs\\libs\\smarty\\plugins\\function.html_options.php','function'=>'smarty_function_html_options',),));
?>

<?php echo '<script'; ?>
>
jQuery(document).ready(function() {	
	$('#Sex, #name, #id_Invalid, #id_Military').addClass('required');	
	
	$('.required').on('change',function() {
		validForm('no','notvalid');
	});	
 });
  
<?php echo '</script'; ?>
>

<div class="form-horizontal row" id="" name="">
	<div class="input-group form-group col-md-7">
		<div for="name" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть назву" aria-label="name"  name="name" id="name" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['name']))) {
echo $_smarty_tpl->tpl_vars['response']->value['name'];
}?>">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="parent_id" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Куди підключається</span></div>
		<?php echo smarty_function_html_options(array('name'=>'parent_id','options'=>$_smarty_tpl->tpl_vars['parent_id']->value,'selected'=>$_smarty_tpl->tpl_vars['response']->value['parent_id'],'id'=>'parent_id','class'=>"form-control inputData"),$_smarty_tpl);?>

	</div>
	<div class="input-group form-group col-md-7">
		<div for="ip" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">IP</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть IP" aria-label="ip"  name="ip" id="ip" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['ip']))) {
echo $_smarty_tpl->tpl_vars['response']->value['ip'];
}?>">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="port" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Порт</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть порт" aria-label="ip"  name="port" id="port" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['port']))) {
echo $_smarty_tpl->tpl_vars['response']->value['port'];
}?>">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="device_type_id" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Тип приладу</span></div>
		<?php echo smarty_function_html_options(array('name'=>'device_type_id','options'=>$_smarty_tpl->tpl_vars['devicetype']->value,'selected'=>$_smarty_tpl->tpl_vars['response']->value['device_type_id'],'id'=>'device_type_id','class'=>"form-control inputData"),$_smarty_tpl);?>

	</div>
	<div class="input-group form-group col-md-7">
		<div for="floor" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Поверх</span></div>
		<?php echo smarty_function_html_options(array('name'=>'floor','options'=>$_smarty_tpl->tpl_vars['floor']->value,'selected'=>$_smarty_tpl->tpl_vars['response']->value['floor'],'id'=>'floor','class'=>"form-control inputData"),$_smarty_tpl);?>

	</div>
	<div class="input-group form-group col-md-8">		
		<div class="input-group col-md-12">
			<textarea type="text" class="form-control inputData" placeholder="Опис" aria-label="description"  name="description" id="description"><?php if ((isset($_smarty_tpl->tpl_vars['response']->value['description']))) {
echo $_smarty_tpl->tpl_vars['response']->value['description'];
}?></textarea>
		</div>
	</div>	
	
	



	
	<input type="hidden" name="controller" class="inputData" id="controller" value="Device">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab " value="<?php echo $_smarty_tpl->tpl_vars['divID']->value;?>
">
	<input type="hidden" name="id" class="inputData" id="id" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['id']))) {
echo $_smarty_tpl->tpl_vars['response']->value['id'];
}?>">
</div><?php }
}
