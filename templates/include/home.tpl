<div class='zoomable' data-width="3277" data-height="2892">
{foreach from=$list key=k item=item}		
	<div class="droppable lock ui-widget-content menuContext" style="width:{$item.size_w}px;height:{$item.size_h}px;left:{$item.left}px;top:{$item.top}px; font-size:17px; color:{$item.color}" data-lock="lock" data-unlock="unlock" data-del="{$k}" data-edit="{$k}" data-controller="Device" data-action="{$tab}" id="el{$k}">
		{*<p>{$item.name}</p>*}
		<i class="fa {$item.icon}"></i>
	</div>
{/foreach}
</div>