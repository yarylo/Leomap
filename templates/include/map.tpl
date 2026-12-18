<div class='zoomable' data-width="{$floorMap.width}" data-height="{$floorMap.height}" style="width:{$floorMap.width}px;height:{$floorMap.height}px;{if $floorMap.image}background-image:url('{$floorMap.image|escape}');{else}background-image:none;background-color:#f4f4f4;{/if}">
{foreach from=$list key=k item=item}		
	<div class="droppable lock ui-widget-content{if $canEdit} menuContext{/if}" style="width:{$item.size_w}px;height:{$item.size_h}px;left:{$item.left}px;top:{$item.top}px; font-size:15.5px; color:{$item.color|escape}; border: 2px solid {$item.color|escape};" data-parent="{$item.parent_id}" data-type="{$item.device_type_id}" data-name="{$item.name|escape}" data-cabinet="{$item.cabinet}"{if $item.ping eq 1 && $item.ip neq '' && $item.ip neq '0'} data-ping="1" data-ip="{$item.ip|escape}" data-port="{$item.port}"{/if} {if $canEdit}data-lock="lock" data-unlock="unlock" data-del="{$k}" data-edit="{$k}" data-controller="Device" data-action="{$tab}"{/if} id="el{$k}"  title="{$item.name|escape}">
		
		<i class="fa {$item.icon|escape}"></i>{if $item.ping eq 1}<span class="pingdot"></span>{/if}
	</div>
{/foreach}
</div>
