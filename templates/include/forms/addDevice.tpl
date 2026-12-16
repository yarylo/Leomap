{literal}
<script>
jQuery(document).ready(function() {	
	$('#Sex, #name, #id_Invalid, #id_Military').addClass('required');	
	
	$('.required').on('change',function() {
		validForm('no','notvalid');
	});	
 });
  
</script>
{/literal}
<div class="form-horizontal row" id="" name="">
	<div class="input-group form-group col-md-7">
		<div for="name" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть назву" aria-label="name"  name="name" id="name" value="{if isset($response.name)}{$response.name}{/if}">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="parent_id" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Куди підключається</span></div>
		{html_options name=parent_id options=$parent_id selected=$response.parent_id id=parent_id class="form-control inputData"}
	</div>
	<div class="input-group form-group col-md-7">
		<div for="ip" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">IP</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть IP" aria-label="ip"  name="ip" id="ip" value="{if isset($response.ip)}{$response.ip}{/if}">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="port" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Порт</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть порт" aria-label="ip"  name="port" id="port" value="{if isset($response.port)}{$response.port}{/if}">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="device_type_id" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Тип приладу</span></div>
		{html_options name=device_type_id options=$devicetype selected=$response.device_type_id id=device_type_id class="form-control inputData"}
	</div>
	<div class="input-group form-group col-md-7">
		<div for="floor" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Поверх</span></div>
		{html_options name=floor options=$floor selected=$response.floor id=floor class="form-control inputData"}
	</div>
	<div class="input-group form-group col-md-8">		
		<div class="input-group col-md-12">
			<textarea type="text" class="form-control inputData" placeholder="Опис" aria-label="description"  name="description" id="description">{if isset($response.description)}{$response.description}{/if}</textarea>
		</div>
	</div>	
	
	
{*	
	<div class="input-group form-group col-md-7">
		<div for="id_Education" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Освіта</span></div>
		{html_options name=id_Education options=$edu selected=$response.id_Education id=id_Education class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Education','Education')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>
	<div class="input-group form-group col-md-4">
		<input type="text" class="form-control inputData" placeholder="Стаж роботи" aria-label="Stage"  name="Stage" id="Stage" value="{if isset($response.Stage)}{$response.Stage}{/if}">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="id_Invalid" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Інвалідність</span></div>
		{html_options name=id_Invalid options=$inv selected=$response.id_Invalid id=id_Invalid class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Invalid','Invalid')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>	
	<div class="input-group form-group col-md-7">
		<div for="id_Military" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Військова зобов'язаність</span></div>
		{html_options name=id_Military options=$mil selected=$response.id_Military id=id_Military class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Military','Military')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>	
	<div class="input-group form-group col-md-7">
		<div for="id_Position" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Посада</span></div>
		{html_options name=id_Position options=$pos selected=$response.id_Position id=id_Position class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Position','id_Position')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>
*}



	
	<input type="hidden" name="controller" class="inputData" id="controller" value="Device">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab " value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id}{/if}">
</div>