<div class="form-horizontal row" id="" name="">
	<input type="hidden" class="inputData" name="plant_id" id="plant_id" value="{if isset($response.plant_id)}{$response.plant_id|escape}{/if}">
	<div class="input-group form-group col-md-8">
		<div for="name" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Назва</span></div>
		<input type="text" class="form-control inputData required" placeholder="Назва" aria-label="name"  name="name" id="name" value="{if isset($response.name)}{$response.name|escape}{/if}">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="port_quantity" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Кількість портів</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть кількість портів" aria-label="port_quantity"  name="port_quantity" id="port_quantity" value="{if isset($response.port_quantity)}{$response.port_quantity|escape}{/if}">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="size_w" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Ширина</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть ширину" aria-label="size_w"  name="size_w" id="size_w" value="{if isset($response.size_w)}{$response.size_w|escape}{/if}">
	</div>
	<div class="input-group form-group col-md-8">
		<div for="size_h" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Висота</span></div>
		<input type="text" class="form-control inputData" placeholder="Вкажіть висоту" aria-label="size_h"  name="size_h" id="size_h" value="{if isset($response.size_h)}{$response.size_h|escape}{/if}">
	</div>
	<div class="input-group form-group col-md-8">		
		<div class="input-group col-md-12">
			<textarea type="text" class="form-control inputData" placeholder="Опис" aria-label="description"  name="description" id="description">{if isset($response.description)}{$response.description|escape}{/if}</textarea>
		</div>
	</div>
	<div class="input-group form-group col-md-8">
		<div for="icon" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Іконка</span></div>
		{html_options name=icon options=$icon selected=$response.icon id=icon class="form-control inputData" size=5}		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="color" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Колір</span></div>
		<input type="text" class="form-control inputData colorpicker" placeholder="Виберіть колір" aria-label="color" name="color" id="color" value="{if isset($response.color)}{$response.color|escape}{/if}" style="background:{if isset($response.color)}{$response.color|escape};{/if}">
	</div>		
	<div class="input-group form-group col-md-8">
		<div for="selectable" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Вибирається</span></div>
		<input name="selectable" type="checkbox" id=selectable class="form-control inputData" value="1" {if $response.selectable eq "1"}checked{/if}/>		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="cabinet" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Шафа (ящик)</span></div>
		<input name="cabinet" type="checkbox" id=cabinet class="form-control inputData" value="1" {if $response.cabinet eq "1"}checked{/if}/>		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="browser_conf" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Налаштування через браузер</span></div>
		<input name="browser_conf" type="checkbox" id=browser_conf class="form-control inputData" value="1" {if $response.browser_conf eq "1"}checked{/if}/>		
	</div>
	<div class="input-group form-group col-md-8">
		<div for="ping" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Ping</span></div>
		<input name="ping" type="checkbox" id=ping class="form-control inputData" value="1" {if $response.ping eq "1"}checked{/if}/>		
	</div>
	<input type="hidden" name="controller" class="inputData" id="controller" value="Settings">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab " value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($response.id)}{$response.id|escape}{/if}">
	<input type="hidden" name="refresh" class="" id="refresh" value="{if isset($response.refresh)}{$response.refresh|escape}{/if}">
</div>

{literal}
<script>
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

</script>
{/literal}