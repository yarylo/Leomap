<div class="col-md-3 row tabTitle">
	{$tabTitle}
</div>

<div class="col-md-7 row">
{if isset($filter)}
	{include file="include/filters/$filter.tpl"}
{/if}
</div>

<div class="col-md-2 row">
	<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Settings','{$tab}','')"><i class="fa fa-plus"></i> Додати тип пристрою</button>
</div>

<div class="col-md-12 row">
	<div class="table">
		<div class="table-row header blue">
			{foreach from=$tableTitle key=item item=width}		
				<div class="cell" style="width:{$width}">
					{$item}
				</div>
			{/foreach}
		</div>	
		{$i = 1}
		{foreach from=$list key=k item=v}
		<div class="table-row menuContext"  data-edit="{$k}" data-del="{$k}" data-controller="Settings" data-action="{$tab}">
			<div class="cell">
				{$i}
			</div>
			<div class="cell">
				{$v.name}
			</div>
			<div class="cell">
				{$v.port_quantity}
			</div>
			<div class="cell">
				{$v.description}
			</div>
			<div class="cell" style="color: {$v.color}">
				<i class="fa {$v.icon}"></i>
			</div>
			<div class="cell">
				{$v.size_w}
			</div>
			<div class="cell">
				{$v.size_h}
			</div>
			<div class="cell">
				<input name="ping" type="checkbox" id=ping class="form-control inputData" value="1" {if $v.ping eq "1"}checked{/if} disabled/>
			</div>
			<div class="cell">
				<input name="browser_conf" type="checkbox" id=ping class="form-control inputData" value="1" {if $v.browser_conf eq "1"}checked{/if} disabled/>
			</div>
			<div class="cell">
				<input name="selectable" type="checkbox" id=selectable class="form-control inputData" value="1" {if $v.selectable eq "1"}checked{/if} disabled/>
			</div>
			<div class="cell">
				<input name="cabinet" type="checkbox" id=cabinet class="form-control inputData" value="1" {if $v.cabinet eq "1"}checked{/if} disabled/>
			</div>
			
{*
			<div class="cell">
				<span class="action" onclick="edit('Settings','{$tab}','{$k}')" title="Редагувати"><i class="fa fa-edit"></i></span> |
				<span class="action" onclick="del('Settings','{$tab}','{$k}')"  title="Видалити"><i class="fa fa-trash"></i></span>								
			</div>
*}
		</div> 
		{$i = $i+1}
		{/foreach}   
	</div>
</div>
