{include file='include/header.tpl'}


<div class="main">
	<div class="controll">
	<span class="user">{$smarty.const.USER}</span>
	<a href="/leomap/">Home</a> | <a href="/leomap/settings.php">Settings</a>
	<div class="col-md-2 row">
		<button class="btn btn-success btn-sm margin-5 add" type="button" onclick="edit('Device','{$tab}','')"><i class="fa fa-plus"></i> Додати пристрій</button>
	</div>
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