<div class="form-horizontal row">
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Ім'я користувача</span></div>
		<input type="text" class="form-control inputData required" placeholder="Логін користувача" aria-label="name" name="name" id="name" value="{if isset($response.name)}{$response.name|escape}{/if}">
	</div>
	<div class="col-md-10 text-muted" style="font-size:12px;">
		Вказуйте логін так, як він приходить із авторизації (REMOTE_USER), без домену.
	</div>
	<input type="hidden" name="controller" class="inputData" id="controller" value="Users">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab" value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id}{/if}">
</div>
