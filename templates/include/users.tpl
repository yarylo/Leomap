<div class="col-md-3 row tabTitle"><h5 class="page-title"><i class="fa fa-users"></i> Користувачі</h5></div>

<div class="col-md-7 row">
</div>

<div class="col-md-2 row">
	<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Users','{$tab}','')"><i class="fa fa-plus"></i> Додати користувача</button>
</div>

<div class="col-md-12 row">
	<div class="table">
		<div class="table-row header blue">
			{foreach from=$tableTitle key=item item=width}
				<div class="cell" style="width:{$width}">{$item}</div>
			{/foreach}
		</div>
		{$i = 1}
		{foreach from=$list key=k item=v}
		<div class="table-row menuContext" data-edit="{$k}" data-del="{$k}" data-controller="Users" data-action="{$tab}">
			<div class="cell">{$i}</div>
			<div class="cell">{$v.name|escape}{if $v.name|lower eq $smarty.const.USER|lower} <span class="badge badge-info">це ви</span>{/if}</div>
		</div>
		{$i = $i+1}
		{/foreach}
	</div>
</div>
