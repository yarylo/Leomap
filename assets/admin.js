// Вибір заводу на карті (для супер-адміна та користувачів з кільома заводами)
function changeFactory(id){
	window.location.href = window.location.pathname + '?factory=' + encodeURIComponent(id);
}

// Кнопка адміністрування в заголовку панелі не має запускати перетягування панелі
jQuery(document).ready(function() {
	var $panel = $('.controll-map');
	if($panel.length && $panel.hasClass('ui-draggable')){
		$panel.draggable('option', 'cancel', '.panel-toggle, .panel-nav a, .panel-admin');
	}
});
