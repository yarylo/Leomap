<?php
/* Smarty version 3.1.44, created on 2025-06-30 10:47:14
  from 'C:\SERVER\data\htdocs\leomap\templates\include\forms\addSetting.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_6862410206daa8_34260774',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dd8ed8d158a2e7c9dd48968c40d192b0dfd478b5' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\include\\forms\\addSetting.tpl',
      1 => 1751269628,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6862410206daa8_34260774 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\SERVER\\data\\htdocs\\libs\\smarty\\plugins\\function.html_options.php','function'=>'smarty_function_html_options',),));
?>
<div class="form-horizontal row" id="" name="">
	<div class="input-group form-group col-md-8">
		<div for="name" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control inputData required" placeholder="Назва" aria-label="name"  name="name" id="name" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['name']))) {
echo $_smarty_tpl->tpl_vars['response']->value['name'];
}?>">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="port_quantity" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Кількість портів</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть кількість портів" aria-label="port_quantity"  name="port_quantity" id="port_quantity" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['port_quantity']))) {
echo $_smarty_tpl->tpl_vars['response']->value['port_quantity'];
}?>">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="size_w" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Ширина</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть ширину" aria-label="size_w"  name="size_w" id="size_w" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['size_w']))) {
echo $_smarty_tpl->tpl_vars['response']->value['size_w'];
}?>">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="size_h" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Висота</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть висоту" aria-label="size_h"  name="size_h" id="size_h" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['size_h']))) {
echo $_smarty_tpl->tpl_vars['response']->value['size_h'];
}?>">
	</div>
	<div class="input-group form-group col-md-8">		
		<div class="input-group col-md-12">
			<textarea type="text" class="form-control inputData" placeholder="Опис" aria-label="description"  name="description" id="description"><?php if ((isset($_smarty_tpl->tpl_vars['response']->value['description']))) {
echo $_smarty_tpl->tpl_vars['response']->value['description'];
}?></textarea>
		</div>
	</div>
	<div class="input-group form-group col-md-8">
		<div for="icon" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Іконка</span></div>
		<?php echo smarty_function_html_options(array('name'=>'icon','options'=>$_smarty_tpl->tpl_vars['icon']->value,'selected'=>$_smarty_tpl->tpl_vars['response']->value['icon'],'id'=>'icon','class'=>"form-control inputData",'size'=>5),$_smarty_tpl);?>
		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="color" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Колір</span></div>
		<input type="text" class="form-control inputData colorpicker" placeholder="Виберіть колір" aria-label="color" name="color" id="color" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['color']))) {
echo $_smarty_tpl->tpl_vars['response']->value['color'];
}?>" style="background:<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['color']))) {
echo $_smarty_tpl->tpl_vars['response']->value['color'];?>
;<?php }?>">
	</div>		
	<div class="input-group form-group col-md-8">
		<div for="selectable" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Вибирається</span></div>
		<input name="selectable" type="checkbox" id=selectable class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['response']->value['selectable'] == "1") {?>checked<?php }?>/>		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="browser_conf" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Налаштування через браузер</span></div>
		<input name="browser_conf" type="checkbox" id=browser_conf class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['response']->value['browser_conf'] == "1") {?>checked<?php }?>/>		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="ping" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Ping</span></div>
		<input name="ping" type="checkbox" id=ping class="form-control inputData" value="1" <?php if ($_smarty_tpl->tpl_vars['response']->value['ping'] == "1") {?>checked<?php }?>/>		
	</div>
	<input type="hidden" name="controller" class="inputData" id="controller" value="Settings">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab " value="<?php echo $_smarty_tpl->tpl_vars['divID']->value;?>
">
	<input type="hidden" name="id" class="inputData" id="id" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['id']))) {
echo $_smarty_tpl->tpl_vars['response']->value['id'];
}?>">
	<input type="hidden" name="refresh" class="" id="refresh" value="<?php if ((isset($_smarty_tpl->tpl_vars['response']->value['refresh']))) {
echo $_smarty_tpl->tpl_vars['response']->value['refresh'];
}?>">
</div>


<?php echo '<script'; ?>
>
jQuery(document).ready(function() {	
	$('#name, #size_w, #size_h').addClass('required');		
	$('.required').on('change',function() {
		validForm('no','notvalid');
	});	
 });

var source = document.querySelector('.colorpicker'),        
	picker = new CP(source),
	box_1 = document.createElement('span'),
	box_2 = document.createElement('span');

picker.on("enter", function() {
	var color = '#' + CP._HSV2HEX(this.get());
	box_1.title = color;
	box_2.title = color;
	box_1.style.backgroundColor = color;
	box_2.style.backgroundColor = color;
});

picker.on("change", function(color) {
	box_2.title = '#' + color;
	box_2.style.backgroundColor = '#' + color;	
});

box_1.className = 'color-view';
box_2.className = 'color-view';

picker.self.firstChild.appendChild(box_1);
picker.self.firstChild.appendChild(box_2);

// click to reset
box_1.addEventListener("click", function(e) {
	var color = this.title;
	picker.set(color);
	box_2.title = color;
	box_2.style.backgroundColor = color;
	e.stopPropagation();
}, false);

// click to set
box_2.addEventListener("click", function(e) {
	var color = this.title;
	picker.exit();
	picker.source.value = color;
	picker.source.style.backgroundColor = color;
	picker.source.focus();

}, false);

<?php echo '</script'; ?>
>
<?php }
}
