{include file='include/headerHome.tpl'}


<div class="main">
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