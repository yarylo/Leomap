<div class='zoomable' data-width="3277" data-height="2892">
{foreach from=$list key=k item=item}		
	<div class="droppable lock ui-widget-content menuContext" style="width:{$item.size_w}px;height:{$item.size_h}px;left:{$item.left}px;top:{$item.top}px; font-size:15.5px; color:{$item.color}; border: 2px solid {$item.color};" data-lock="lock" data-unlock="unlock" data-del="{$k}" data-edit="{$k}" data-controller="Device" data-action="{$tab}" id="el{$k}"  title="{$item.name}">
		
		<i class="fa {$item.icon}"></i>
	</div>
{/foreach}
</div>
