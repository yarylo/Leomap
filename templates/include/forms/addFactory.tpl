{literal}
<script>
jQuery(document).ready(function() {
	$('#name').addClass('required');
	$('.required').on('change',function() {
		validForm('no','notvalid');
	});
});
</script>
{/literal}
<div class="form-horizontal row">
	<div class="input-group form-group col-md-9">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control inputData" placeholder="Напр. Завод №2" aria-label="name" name="name" id="name" value="{if isset($response.name)}{$response.name|escape}{/if}">
	</div>

	<input type="hidden" name="controller" class="inputData" id="controller" value="Factory">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab" value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id}{/if}">
</div>
