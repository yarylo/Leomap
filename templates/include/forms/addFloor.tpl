<div class="form-horizontal row">
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control" placeholder="Напр. 2 поверх" name="name" id="floor_name" value="{if isset($response.name)}{$response.name|escape}{/if}">
	</div>
	<div class="input-group form-group col-md-10">
		<div class="input-group-prepend col-md-4"><span class="input-group-text col-md-12">Схема приміщень</span></div>
		<input type="file" class="form-control" name="image" id="floor_image" accept="image/jpeg,image/png,image/gif,image/webp">
	</div>
	<div class="col-md-10 text-muted" style="font-size:12px;margin-bottom:10px;">
		JPG, PNG, GIF або WEBP, до 20 МБ.{if isset($response.id)} Залиште порожнім, щоб не змінювати поточну схему.{/if}
	</div>
	{if !empty($response.image)}
	<div class="col-md-10">
		<img src="{$response.image|escape}" alt="" style="max-width:100%;max-height:260px;border:1px solid #ccc;">
	</div>
	{/if}
	<input type="hidden" id="floor_plant" value="{if isset($response.plant_id)}{$response.plant_id|escape}{/if}">
	<input type="hidden" id="floor_id" value="{if isset($response.id)}{$response.id|escape}{/if}">
</div>
