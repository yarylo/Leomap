{include file='include/header.tpl'}


<div class="main">
	<div class="sidebar">
	<div class="controll">
		<div class="panel-head">
			<div class="panel-user">
				<span class="user"><i class="fa fa-user-circle"></i> {$smarty.const.USER}</span>
				{if $isAdmin}<a href="/leomap/admin.php" class="panel-admin{if $tpl_name eq 'admin'} active{/if}" title="Адміністрування: користувачі та заводи"><i class="fa fa-users"></i></a>{/if}
			</div>
			<nav class="panel-nav">
				<a href="/leomap/"><i class="fa fa-map-o"></i> Карта</a>
				{if $isAdmin}<a href="/leomap/settings.php"><i class="fa fa-cog"></i> Налаштування</a>{/if}
			</nav>
		</div>
		{if $tpl_name eq 'settings' && count($plants) gt 1}
		<div class="panel-section plant-panel">
			<label for="plant_select"><i class="fa fa-industry"></i> Завод</label>
			<select id="plant_select" class="form-control form-control-sm" onchange="changePlant(this.value)">
				{html_options options=$plants selected=$curPlant}
			</select>
		</div>
		{/if}
		{if $tpl_name eq 'map'}
		{if $canEdit}<button class="btn btn-success btn-block add" type="button" onclick="edit('Device','{$tab}','',{if isset($curFloor)}'{$curFloor}'{else}''{/if})"><i class="fa fa-plus"></i> Додати пристрій</button>{/if}
		{if count($plants) gt 1}
		<div class="panel-section plant-panel">
			<label for="plant_select"><i class="fa fa-industry"></i> Завод</label>
			<select id="plant_select" class="form-control form-control-sm" onchange="changePlant(this.value)">
				{html_options options=$plants selected=$curPlant}
			</select>
		</div>
		{elseif $curPlant}
		<input type="hidden" id="plant_select" value="{$curPlant}">
		{/if}
		<div class="panel-section floor-panel">
			<label for="floor_select"><i class="fa fa-building-o"></i> Поверх</label>
			<select id="floor_select" class="form-control form-control-sm" onchange="changeFloor(this.value)">
				{html_options options=$floors selected=$curFloor}
			</select>
			{if $canEdit}
			<div class="btn-group btn-group-sm floor-buttons" role="group">
				<button class="btn btn-outline-primary" type="button" title="Додати поверх" onclick="edit('Floor','','','{$curPlant}')"><i class="fa fa-plus"></i></button>
				<button class="btn btn-outline-secondary" type="button" title="Редагувати поверх / змінити схему" onclick="edit('Floor','','{$curFloor}')" {if !$curFloor}disabled{/if}><i class="fa fa-pencil"></i></button>
				<button class="btn btn-outline-danger" type="button" title="Видалити поверх" onclick="deleteFloor('{$curFloor}')" {if !$curFloor}disabled{/if}><i class="fa fa-trash"></i></button>
			</div>
			{/if}
		</div>
		<div class="panel-section search-panel">
			<label for="type_filter"><i class="fa fa-search"></i> Підсвітити на карті</label>
			<select id="type_filter" class="form-control form-control-sm" onchange="applyHighlight()">
				{html_options options=$typeOptions}
			</select>
			<div class="input-group input-group-sm search-input">
				<input type="text" id="device_search" class="form-control" placeholder="Пошук за назвою (від 3 символів)" autocomplete="off">
				<div class="input-group-append">
					<button class="btn btn-outline-secondary" type="button" id="clear_search" title="Скинути" onclick="clearHighlight()"><i class="fa fa-times"></i></button>
				</div>
			</div>
			<div id="search_result" class="search-result"></div>
		</div>
		<div class="panel-section" id="controll">
			{if $canEdit}
			<div class="btn-group btn-group-sm" role="group">
				<button id="lock" class="btn btn-outline-secondary" type="button" title="Заблокувати пристрої"><i class="fa fa-lock"></i> Блок</button>
				<button id="unlock" class="btn btn-outline-secondary" type="button" title="Розблокувати для переміщення"><i class="fa fa-unlock"></i> Рух</button>
			</div>
			{/if}
			<div class="btn-group btn-group-sm" role="group">
				<button id="zplus" class="btn btn-outline-secondary" type="button" title="Збільшити"><i class="fa fa-search-plus"></i></button>
				<button id="zminus" class="btn btn-outline-secondary" type="button" title="Зменшити"><i class="fa fa-search-minus"></i></button>
			</div>
		</div>
		{/if}
	</div>
	{if $tpl_name eq 'map'}
	<div class="controll offline-panel" id="offlinePanel" style="display:none">
		<div class="offline-title"><i class="fa fa-exclamation-triangle"></i> Немає відповіді <span class="badge badge-danger" id="offlineCount">0</span></div>
		<ul class="offline-list" id="offlineList"></ul>
	</div>
	<script>var PING_DEVICES = {$pingJson};</script>
	{/if}
	</div>
	<div class="scroll">
		<div id="scroll" class="dragscroll">
			{if $tpl_name eq 'map' && !$curPlant}
				<div class="no-plant"><i class="fa fa-info-circle"></i> Вам не призначено жодного заводу. Зверніться до адміністратора.</div>
			{/if}
			{if isset($tpl_name)}
				{include file="include/$tpl_name.tpl"}
			{/if}
		</div>
	</div>
</div>
<div class="modal fade" id="addEdit" tabindex="-1" role="dialog" aria-labelledby="addEdit" aria-hidden="true"></div>
<div id="contMenu" style="display:none"></div>
<div id="messageContainer" style="display:none">
	<div id="message"></div>
</div>
{include file='include/bottom.tpl'}