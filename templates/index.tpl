{include file='include/header.tpl'}


<div class="main">
	<div class="controll">
	<span class="user">{$smarty.const.USER}</span>
	<a href="/leomap/">Home</a> | <a href="/leomap/settings.php">Settings</a>
	<div class="col-md-2 row">
		<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Device','{$tab}','',{if isset($curFloor)}'{$curFloor}'{else}''{/if})"><i class="fa fa-plus"></i> Додати пристрій</button>
	</div>
	{if $tpl_name eq 'map'}
	<div class="floor-panel">
		<label for="floor_select">Поверх:</label>
		<select id="floor_select" class="form-control form-control-sm" onchange="changeFloor(this.value)">
			{html_options options=$floors selected=$curFloor}
		</select>
		<div class="floor-buttons">
			<button class="btn btn-primary btn-sm" type="button" title="Додати поверх" onclick="edit('Floor','','')"><i class="fa fa-plus"></i></button>
			<button class="btn btn-warning btn-sm" type="button" title="Редагувати поверх / змінити схему" onclick="edit('Floor','','{$curFloor}')" {if !$curFloor}disabled{/if}><i class="fa fa-edit"></i></button>
			<button class="btn btn-danger btn-sm" type="button" title="Видалити поверх" onclick="deleteFloor('{$curFloor}')" {if !$curFloor}disabled{/if}><i class="fa fa-trash"></i></button>
		</div>
	</div>
	{/if}
		<div id="controll">
			<button id="lock" >LOCK</button>
			<button id="unlock" >UNLOCK</button>

			<br/>
			<button id="zplus" >+</button>
			<button id="zminus" >-</button>
		</div>
	</div>
	<div class="scroll">
		<div id="scroll" class="dragscroll">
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