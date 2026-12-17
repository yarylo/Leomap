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
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Логін</span></div>
		<input type="text" class="form-control inputData" placeholder="Логін користувача" aria-label="name" name="name" id="name" value="{if isset($response.name)}{$response.name|escape}{/if}" {if $isSelf}readonly{/if}>
	</div>
	<div class="input-group form-group col-md-9">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Роль</span></div>
		{if $isSelf}
			{html_options name=role options=$roles selected=$response.role id=role class="form-control inputData" disabled="disabled"}
		{else}
			{html_options name=role options=$roles selected=$response.role id=role class="form-control inputData"}
		{/if}
	</div>
	<div class="input-group form-group col-md-9">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Заводи</span></div>
		<div class="form-control factory-checks">
			{foreach from=$factoryList item=f}
			<label class="factory-check"><input type="checkbox" class="inputData" name="fac_{$f.id}" value="{$f.id}" {if $f.checked}checked{/if}> {$f.name|escape}</label>
			{foreachelse}
			<span class="text-muted">Немає доступних заводів</span>
			{/foreach}
		</div>
	</div>
	<div class="col-md-9 text-muted" style="font-size:12px;margin-bottom:10px;">
		Супер-адмін бачить усі заводи. Адмін заводу редагує поверхи та пристрої свого заводу, користувач лише переглядає.
	</div>

	<input type="hidden" name="controller" class="inputData" id="controller" value="Admin">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab" value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id}{/if}">
</div>
