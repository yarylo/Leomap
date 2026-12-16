{if isset($confirm)}

	<!-- Modal Confirm-->
	<div class="modal-dialog draggable"> 
		<div class="modal-content confirm"> 
			<div class="modal-header"> Увага! </div> 
			<div class="modal-body"> Ви дійсно бажаєте видалити ( {$ID} )? </div> 
			<div class="modal-footer">				
				<button type="button" class="btn btn-default" data-target="modal" data-dismiss="modal">Скачувати</button>
				<button type="button" class="btn btn-danger" data-target="modal" data-dismiss="modal" id="delete"  onclick="">Видалити</button>
			</div>			
		</div>
	</div>
	<!-- End Modal Confirm-->

{else}

	<!-- Modal Add/Edit-->
	<div class="modal-dialog modal-dialog-centered modal-{if isset($modal)}{$modal}{/if}lg draggable" role="document">
	<div class="modal-content">
	  <div class="modal-header">
		<h5 class="modal-title"> {$title} </h5>
		{*
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		  <span aria-hidden="true">&times;</span>
		</button>
		*}
	  </div>
	  <div class="modal-body" id="modal-body">
		{include file="include/forms/$form.tpl"}
	  </div>
	  <div class="modal-footer">
		{if $form eq 'addFloor'}
		<button type="button" id="submit_button" class="btn btn-success" onclick="saveFloor()"><i class="fa fa-save"></i> Зберегти</button>
		{elseif !isset($view) || $view neq 'view'}
		<button type="button" id="submit_button" class="btn btn-success" onclick="add('{$divID}', 'validForm')"><i class="fa fa-save"></i> Зберегти</button>
		{/if}
		<button type="button" class="btn btn-danger" data-target="modal" data-dismiss="modal"><i class="fa fa-close"></i> Закрити</button>	
	  </div>
	</div>
	</div>
	<!-- End Modal Add/Edit-->

{/if}