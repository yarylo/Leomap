<div class="admin-page">

	<div class="admin-toolbar">
		<h4><i class="fa fa-users"></i> Користувачі</h4>
		<button class="btn btn-success btn-sm add" type="button" onclick="edit('Admin','User','')"><i class="fa fa-user-plus"></i> Додати користувача</button>
	</div>

	<div class="table">
		<div class="table-row header blue">
			<div class="cell" style="width:55px">№</div>
			<div class="cell" style="width:240px">Логін</div>
			<div class="cell" style="width:160px">Роль</div>
			<div class="cell">Заводи</div>
			<div class="cell" style="width:80px"></div>
		</div>
		{$i = 1}
		{foreach from=$users key=k item=v}
		<div class="table-row menuContext" data-edit="{$k}"{if $v.can_del} data-del="{$k}"{/if} data-controller="Admin" data-action="User">
			<div class="cell">{$i}</div>
			<div class="cell">{$v.name|escape}{if $v.is_self} <span class="text-muted">(ви)</span>{/if}</div>
			<div class="cell"><span class="role-badge role-{$v.role}">{if isset($roleNames[$v.role])}{$roleNames[$v.role]}{else}{$v.role|escape}{/if}</span></div>
			<div class="cell">{if $v.role eq 'superadmin'}Усі заводи{else}{$v.factories|escape}{/if}</div>
			<div class="cell">
				<span class="action" onclick="edit('Admin','User','{$k}')" title="Редагувати"><i class="fa fa-edit"></i></span>
				{if $v.can_del} | <span class="action" onclick="del('Admin','User','{$k}')" title="Видалити"><i class="fa fa-trash"></i></span>{/if}
			</div>
		</div>
		{$i = $i+1}
		{/foreach}
	</div>

	{if $isSuper}
	<div class="admin-toolbar">
		<h4><i class="fa fa-industry"></i> Заводи</h4>
		<button class="btn btn-success btn-sm add" type="button" onclick="edit('Factory','Factory','')"><i class="fa fa-plus"></i> Додати завод</button>
	</div>

	<div class="table">
		<div class="table-row header blue">
			<div class="cell" style="width:55px">№</div>
			<div class="cell">Назва</div>
			<div class="cell" style="width:100px">Поверхів</div>
			<div class="cell" style="width:120px">Користувачів</div>
			<div class="cell" style="width:110px"></div>
		</div>
		{$j = 1}
		{foreach from=$factoryRows key=k item=v}
		<div class="table-row menuContext" data-edit="{$k}" data-del="{$k}" data-controller="Factory" data-action="Factory">
			<div class="cell">{$j}</div>
			<div class="cell">{$v.name|escape}</div>
			<div class="cell">{$v.floors_cnt}</div>
			<div class="cell">{$v.users_cnt}</div>
			<div class="cell">
				<a class="action" href="/leomap/?factory={$k}" title="Відкрити карту заводу"><i class="fa fa-map-o"></i></a> |
				<span class="action" onclick="edit('Factory','Factory','{$k}')" title="Редагувати"><i class="fa fa-edit"></i></span> |
				<span class="action" onclick="del('Factory','Factory','{$k}')" title="Видалити"><i class="fa fa-trash"></i></span>
			</div>
		</div>
		{$j = $j+1}
		{/foreach}
	</div>
	{/if}

</div>
