<div class="form-horizontal row">
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">{if $response.is_group}Група AD{else}Логін{/if}</span></div>
		<input type="text" class="form-control inputData required" placeholder="{if $response.is_group}Назва групи в Active Directory{else}Логін користувача{/if}" name="name" id="name" value="{if isset($response.name)}{$response.name|escape}{/if}" {if $isSelf}readonly{/if}>
	</div>
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Роль</span></div>
		<select name="role" id="user_role" class="form-control inputData" {if $isSelf}disabled{/if}>
			{foreach from=$roleOptions key=rk item=rn}
			<option value="{$rk}" {if $response.role eq $rk}selected{/if}>{$rn|escape}</option>
			{/foreach}
		</select>
	</div>
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Завод</span></div>
		<select name="plant_id" id="user_plant" class="form-control inputData" {if $isSelf || !$isSuper}disabled{/if}>
			{foreach from=$plantOptions key=pk item=pn}
			<option value="{$pk}" {if $response.plant_id eq $pk}selected{/if}>{$pn|escape}</option>
			{/foreach}
		</select>
	</div>
	{if $isSuper}
	<div class="input-group form-group col-md-10" id="extra_plants_row">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Додаткові заводи</span></div>
		<select name="extra_plants" id="extra_plants" class="form-control inputData" multiple size="4">
			{foreach from=$plantOptions key=pk item=pn}
			<option value="{$pk}" {if in_array($pk, $response.extra)}selected{/if}>{$pn|escape}</option>
			{/foreach}
		</select>
	</div>
	<div class="col-md-10 text-muted" style="font-size:12px;">
		Додаткові заводи доступні лише для ролі «Користувач» (лише перегляд). Адмін заводу бачить і редагує тільки свій завод, супер-адмін — усі.
	</div>
	{/if}
	{if $isSelf}
	<div class="col-md-10 text-muted" style="font-size:12px;">Власні роль і завод змінити не можна.</div>
	{/if}
	{if $response.is_group}
	<div class="col-md-10 text-muted" style="font-size:12px;">Права отримують усі члени цієї групи AD (з урахуванням вкладених груп). Якщо користувач є і окремим записом, і в кількох групах, діє найвища роль, а заводи об'єднуються.</div>
	{/if}
	<input type="hidden" name="is_group" class="inputData" id="is_group" value="{if $response.is_group}1{else}0{/if}">
	<input type="hidden" name="controller" class="inputData" id="controller" value="User">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab" value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id}{/if}">
</div>
{literal}
<script>
jQuery(function(){
	function toggleExtra(){
		var isUser = $('#user_role').val() === 'user';
		$('#extra_plants').prop('disabled', !isUser);
		$('#extra_plants_row').css('opacity', isUser ? 1 : 0.5);
	}
	$('#user_role').on('change', toggleExtra);
	toggleExtra();
	$('.required').on('change', function(){ validForm('no','notvalid'); });
});
</script>
{/literal}
