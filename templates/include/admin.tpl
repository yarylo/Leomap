<div class="admin-wrap">
	<div class="admin-block">
		<div class="admin-title">
			<span><i class="fa fa-users"></i> Користувачі</span>
			<span>
				<button class="btn btn-success btn-sm" type="button" onclick="edit('User','User','','user')"><i class="fa fa-plus"></i> Додати користувача</button>
				<button class="btn btn-success btn-sm" type="button" onclick="edit('User','User','','group')"><i class="fa fa-plus"></i> Додати групу AD</button>
			</span>
		</div>
		<div class="table">
			<div class="table-row header blue">
				<div class="cell" style="width:55px">№</div>
				<div class="cell" style="width:260px">Логін / група AD</div>
				<div class="cell" style="width:160px">Роль</div>
				<div class="cell" style="width:200px">Завод</div>
				<div class="cell">Додаткові заводи (перегляд)</div>
			</div>
			{$i = 1}
			{foreach from=$users item=u}
			<div class="table-row menuContext" data-edit="{$u.id}" {if !in_array($u.id, $meIds)}data-del="{$u.id}"{/if} data-controller="User" data-action="User">
				<div class="cell">{$i}</div>
				<div class="cell">{if $u.is_group}<i class="fa fa-users" title="Група AD"></i> {else}<i class="fa fa-user" title="Користувач"></i> {/if}{$u.name|escape}{if in_array($u.id, $meIds)} <span class="badge badge-info">{if $u.is_group}ваша група{else}це ви{/if}</span>{/if}</div>
				<div class="cell">{$roleNames[$u.role]|default:$u.role|escape}</div>
				<div class="cell">{$u.plant_name|escape}</div>
				<div class="cell">{if $u.role eq 'user'}{$u.extra_plants|escape}{else}&mdash;{/if}</div>
			</div>
			{$i = $i+1}
			{/foreach}
		</div>
		<div class="admin-hint">Редагувати й видаляти можна правою кнопкою миші по рядку. Запис-група діє на всіх членів групи AD.</div>
		{if $isSuper}<div class="admin-hint">Зв'язок з AD (LDAP): {if $ldapOn}налаштовано. Ваші групи: {if $myGroups}{foreach from=$myGroups item=g name=mg}{$g|escape}{if !$smarty.foreach.mg.last}, {/if}{/foreach}{else}не знайдено{/if}{else}не налаштовано (групи AD не використовуються){/if}</div>{/if}
	</div>

	{if $isSuper}
	<div class="admin-block">
		<div class="admin-title">
			<span><i class="fa fa-industry"></i> Заводи</span>
			<button class="btn btn-success btn-sm" type="button" onclick="edit('Plant','Plant','')"><i class="fa fa-plus"></i> Додати завод</button>
		</div>
		<div class="table">
			<div class="table-row header blue">
				<div class="cell" style="width:55px">№</div>
				<div class="cell" style="width:260px">Назва</div>
				<div class="cell" style="width:120px">Поверхів</div>
				<div class="cell" style="width:120px">Пристроїв</div>
				<div class="cell">Користувачів</div>
			</div>
			{$i = 1}
			{foreach from=$plantsAdmin item=p}
			<div class="table-row menuContext" data-edit="{$p.id}" data-del="{$p.id}" data-controller="Plant" data-action="Plant">
				<div class="cell">{$i}</div>
				<div class="cell">{$p.name|escape}</div>
				<div class="cell">{$p.floors}</div>
				<div class="cell">{$p.devices}</div>
				<div class="cell">{$p.users}</div>
			</div>
			{$i = $i+1}
			{/foreach}
		</div>
		<div class="admin-hint">Поверхи й пристрої заводу додаються на карті: виберіть завод у меню та додайте поверх. Видалення заводу видаляє і його поверхи з пристроями.</div>
	</div>
	{/if}
</div>
