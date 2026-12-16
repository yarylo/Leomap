<?php
/* Smarty version 3.1.44, created on 2023-07-18 07:45:29
  from 'C:\SERVER\data\htdocs\leomap\templates\include\modals.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.44',
  'unifunc' => 'content_64b618e9b04777_90721194',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '12b55548b6fa5cb093d559f100bad1dbd27e86b4' => 
    array (
      0 => 'C:\\SERVER\\data\\htdocs\\leomap\\templates\\include\\modals.tpl',
      1 => 1551724418,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:include/forms/".((string)$_smarty_tpl->tpl_vars[\'form\']->value).".tpl' => 1,
  ),
),false)) {
function content_64b618e9b04777_90721194 (Smarty_Internal_Template $_smarty_tpl) {
if ((isset($_smarty_tpl->tpl_vars['confirm']->value))) {?>

	<!-- Modal Confirm-->
	<div class="modal-dialog draggable"> 
		<div class="modal-content confirm"> 
			<div class="modal-header"> Увага! </div> 
			<div class="modal-body"> Ви дійсно бажаєте видалити ( <?php echo $_smarty_tpl->tpl_vars['ID']->value;?>
 )? </div> 
			<div class="modal-footer">				
				<button type="button" class="btn btn-default" data-target="modal" data-dismiss="modal">Скачувати</button>
				<button type="button" class="btn btn-danger" data-target="modal" data-dismiss="modal" id="delete"  onclick="">Видалити</button>
			</div>			
		</div>
	</div>
	<!-- End Modal Confirm-->

<?php } else { ?>

	<!-- Modal Add/Edit-->
	<div class="modal-dialog modal-dialog-centered modal-<?php if ((isset($_smarty_tpl->tpl_vars['modal']->value))) {
echo $_smarty_tpl->tpl_vars['modal']->value;
}?>lg draggable" role="document">
	<div class="modal-content">
	  <div class="modal-header">
		<h5 class="modal-title"> <?php echo $_smarty_tpl->tpl_vars['title']->value;?>
 </h5>
			  </div>
	  <div class="modal-body" id="modal-body">
		<?php $_smarty_tpl->_subTemplateRender("file:include/forms/".((string)$_smarty_tpl->tpl_vars['form']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
	  </div>
	  <div class="modal-footer">
		<?php if ($_smarty_tpl->tpl_vars['view']->value != 'view') {?>
		<button type="button" id="submit_button" class="btn btn-success" onclick="add('<?php echo $_smarty_tpl->tpl_vars['divID']->value;?>
', 'validForm')"><i class="fa fa-save"></i> Зберегти</button>
		<?php }?>
		<button type="button" class="btn btn-danger" data-target="modal" data-dismiss="modal"><i class="fa fa-close"></i> Закрити</button>	
	  </div>
	</div>
	</div>
	<!-- End Modal Add/Edit-->

<?php }
}
}
