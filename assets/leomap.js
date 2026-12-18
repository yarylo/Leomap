function currentFloor(){
	return $('#floor_select').length ? $('#floor_select').val() : '';
}

function currentPlant(){
	return $('#plant_select').length ? $('#plant_select').val() : '';
}

function changePlant(id){
	window.location.href = window.location.pathname + '?plant=' + encodeURIComponent(id);
}

function changeFloor(id){
	var plant = currentPlant();
	window.location.href = window.location.pathname + '?' + (plant !== '' ? 'plant=' + encodeURIComponent(plant) + '&' : '') + 'floor=' + encodeURIComponent(id);
}

// Показує причину відмови сервера (наприклад, 403 - недостатньо прав)
function ajaxFail(xhr){
	var msg = (xhr && xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Помилка сервера' + (xhr ? ' (' + xhr.status + ')' : '');
	$("#message").html(msg);
	showMessage();
}

function saveFloor(){
	var name = $.trim($('#floor_name').val());
	if(name == ''){
		$('#floor_name').addClass('notvalid');
		return;
	}
	var fd = new FormData();
	fd.append('controller', 'Floor');
	fd.append('action', 'add');
	fd.append('id', $('#floor_id').val());
	fd.append('name', name);
	fd.append('plant_id', $('#floor_plant').val() || currentPlant());
	var file = $('#floor_image')[0].files[0];
	if(file){
		fd.append('image', file);
	}
	$('#submit_button').prop('disabled', true);
	$.ajax({
		url: 'index.php',
		type: 'POST',
		data: fd,
		processData: false,
		contentType: false,
		dataType: 'json'
	}).done(function(data){
		if(data.ok){
			changeFloor(data.floor_id);
		}else{
			$('#submit_button').prop('disabled', false);
			$("#message").html(data.message);
			showMessage();
		}
	}).fail(function(xhr){
		$('#submit_button').prop('disabled', false);
		if(xhr.status == 403 || xhr.status == 400) return ajaxFail(xhr);
		$("#message").html("Помилка завантаження. Перевірте розмір файлу.");
		showMessage();
	});
}

function deleteFloor(id){
	if(!id || !confirm('Видалити поточний поверх разом зі схемою?')){
		return;
	}
	$.post("index.php", {controller: 'Floor', action: 'delete', id: id}, function(data){
		$("#message").html(data.message);
		showMessage();
		if(data.ok){
			setTimeout(function(){ changePlant(currentPlant()); }, 800);
		}
	}, 'json').fail(ajaxFail);
}

function add(divID, validFunction){
	var refresh = $('#refresh').val();
	
	if(window[validFunction]('submit','required') == true){
		var param ={};
		param['action']='add';
		param['current_floor']=currentFloor();
		$('.inputData').each(function(){
			var name = $(this).attr('name');
			var type = $(this).attr('type');
			param[name]=$(this).val();
			if(type == 'checkbox'){			
				if($(this).is(':checked')){
					param[name]=$(this).val();
				}else{
					param[name]='';
				}
			}
		});
		
		$.post("index.php",
			param,
			function(data){
				if(refresh != 'false'){ 
					$("#scroll").html(data.main);
					applyHighlight();
				}
				if(data.message){
					$("#message").html(data.message);
					showMessage();
				}
			},'json'
		).fail(ajaxFail);		
		$('#addEdit').modal("hide");
		$('#addEdit').html("");		
		setTimeout(function()
		{
			contextMenu();
		}, 700);			
	}

}

function edit(Controller, TAB, id, param, refresh){	
	if(refresh != false)
		refresh = true;
	$.post("index.php",
	{
		controller: Controller,
		action: 'edit',
		TAB: TAB,
		id: id,
		param: param
	},
		function(data){			
			$("#addEdit").html(data);
			$('#addEdit').modal();
			contextMenu();
		}
	).fail(ajaxFail);
}
function del(Controller, refreshDiv, ID, param, refresh){
	if(refresh != false)
		refresh = true;
	$.post("index.php",
	{
		controller: Controller,
		action: 'delete',
		id: ID,
		parameter: param,
		refreshTab: refreshDiv,
		current_floor: currentFloor(),
		refresh: refresh		
	},
	function(data){
		if(param == 1 && refresh == true){
			$("#scroll").html(data.main);
			applyHighlight();
			if(data.message){
				$("#message").html(data.message);
				showMessage();
			}
		}else{
			if(refresh == true){
				$("#addEdit").html(data.main);
			}
		}		
		setTimeout(function()
		{
			contextMenu();
		}, 700);	
		
	},'json'
	).fail(ajaxFail);
	if(param != 1){
		setTimeout(function()
		{
			$('#delete').attr("onClick","del('" + Controller + "', '" + refreshDiv + "', '" + ID + "','1')");	
			$('#addEdit').modal();	
		}, 200);	
	}
}


function showMessage(){
	setTimeout(function(){$('#messageContainer').show('fade');}, 200);	
	setTimeout(function(){$('#messageContainer').hide('fade');}, 3200);
}

function validForm(action,required){
	var error = '';
	$('.'+required).each(function(){		
		if ($(this).val()==''){
			$(this).addClass('notvalid');
			error += $(this).attr('name')+',';
		} else
			$(this).removeClass('notvalid');
	});
	
	if(action=='submit'){
		if(error ==''){			
			return true;
		}else{			
			return error;
		}
	}
}

function contextMenu(){	
	document.oncontextmenu = function(){return false;};
	$(document).off('.ctx').on('mouseup.ctx', function(e){
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(1);
		$('.menuContext').removeClass('contM');
		$(this).addClass('contM');
	});
	$(document).on('keyup.ctx', function(e){
		if(e.keyCode==27){
			$('.menuContext').removeClass('contMenuActive');
			$('#contMenu').hide(1);
		}
	});
	$(document).on('scroll.ctx', function(e){		
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(1);
	});
	

	$('.menuContext').off('mouseup.ctx').on('mouseup.ctx', function(event){
		setTimeout(function(){$('#messageContainer').hide('fade');}, 100);
	
		if( event.button == 2 ) {			
			$('.menuContext').removeClass('contMenuActive');			
			$('#contMenu').hide(1);
		
			$(this).addClass('contMenuActive');
			$('#contMenu').hide(150);
			var list = '';
			if($(this).data("lock"))
				list+='<li onclick=lock("'+$(this).attr('id')+'")><i class="fa fa-lock"></i> Заблокувати</li>';
			if($(this).data("unlock"))
				list+='<li onclick=unlock("'+$(this).attr('id')+'")><i class="fa fa-unlock"></i>Розблокувати</li>';
			if($(this).data("edit"))
				list+='<li onclick=edit("'+$(this).data("controller")+'","'+$(this).data("action")+'","'+$(this).data("edit")+'","","false")><i class="fa fa-edit"></i> Редагувати</li>';
			if($(this).data("del"))
				list+='<li onclick=del("'+$(this).data("controller")+'","'+$(this).data("action")+'","'+$(this).data("del")+'")><i class="fa fa-trash"></i> Видалити</li>';
			
			
			if(list !=''){
				list ='<ul class="contMenu">'+list;
				list = list+'</ul>';
			}
			setTimeout(function()
			{
				$('#contMenu').html(list);			
				
				$('#contMenu').show(150);
				var pad = 15;
				var w_width = $(window).width();
				var w_height = $(window).height();			
				var m_width = $('.contMenu').width()+pad;
				var m_height = $('.contMenu').height()+pad;
				var m_posX = event.pageX;
				var m_posY = event.pageY-$(document).scrollTop();

				if((m_posX + m_width) > w_width){
					m_posX = m_posX - m_width;
				}
				if((m_posY + m_height) > w_height){
					m_posY = m_posY - m_height;		
				}
				$('.contMenu').css('top',m_posY);
				$('.contMenu').css('left',m_posX);
			}, 150);
		}
	});	
}	

function lock(elem){
	var id = "#"+elem;
	$(''+id+'').addClass('lock').removeClass('unlock');		
	$(''+id+'').draggable('disable');
	$('#scroll').removeClass('nochilddrag');
	$('.lock').mousedown(function(){
		$('#scroll').removeClass('nochilddrag');
	});	
}

// Параметри перетягування пристрою. Якщо це шафа - разом із нею рухаються пристрої, підключені безпосередньо до неї
// (а також вміст вкладених шаф). Пристрої, підключені до комутатора в шафі, залишаються на місці.
function devDragOptions(){
	var children = [];
	return {
		start: function(){
			children = [];
			if($(this).data("cabinet") != 1) return;
			var seen = {};
			seen[$(this).data("edit")] = true;
			var queue = [$(this).data("edit")];
			while(queue.length){
				var pid = queue.shift();
				$('.droppable').filter(function(){ return $(this).attr("data-parent") == pid; }).each(function(){
					var cid = $(this).data("edit");
					if(seen[cid]) return;
					seen[cid] = true;
					if($(this).data("cabinet") == 1) queue.push(cid);
					var p = $(this).position();
					children.push({el: $(this), left: p.left, top: p.top});
				});
			}
		},
		drag: function(event, ui){
			var dx = ui.position.left - ui.originalPosition.left;
			var dy = ui.position.top - ui.originalPosition.top;
			$.each(children, function(i, c){
				c.el.css({left: (c.left + dx) + 'px', top: (c.top + dy) + 'px'});
			});
		},
		stop: function(){
			var devPos = $(this).position();
			saveDevicePosition(devPos.left,devPos.top,$(this).data("edit"));
		}
	};
}

function unlock(elem){
	var id = "#"+elem;
	$(''+id+'').addClass('unlock').removeClass('lock');
	$('.unlock').draggable(devDragOptions());	
	$(''+id+'').draggable('disable').draggable('enable');
	$('.unlock').mousedown(function(){
		$('#scroll').addClass('nochilddrag');
	});
	$('.unlock').mouseup(function(){
		$('#scroll').removeClass('nochilddrag');
	});
}

// Координати курсора відносно видимої області карти (для масштабування навколо курсора)
function cursorInMap(e){
	var $sc = $('.dragscroll');
	if(!e || e.pageX === undefined || !$sc.length)
		return null;
	var off = $sc.offset();
	var x = e.pageX - off.left, y = e.pageY - off.top;
	if(x < 0 || y < 0 || x > $sc.width() || y > $sc.height())
		return null;
	return {x: x, y: y};
}

function zoomScroll(dsL, dsT, f, c){
	var $sc = $('.dragscroll');
	var cx = c ? c.x : $sc.width() / 2;
	var cy = c ? c.y : $sc.height() / 2;
	// точка карти під курсором залишається під курсором
	$sc.scrollLeft((dsL + cx) * f - cx);
	$sc.scrollTop((dsT + cy) * f - cy);
}

function zoomIn(c){
	var sw = $('.zoomable').width();
	var sh = $('.zoomable').height();
	var dsL = $('.dragscroll').scrollLeft();
	var dsT = $('.dragscroll').scrollTop();
	$('.zoomable').width(sw*1.05+'px').height(sh*1.05+'px');
	
	var dw = 0;
	var dh = 0;
	var dl = 0;
	var dt = 0;
	
	$('.droppable').each(function(){						
		var dpos = $(this).position();
		dw = $(this).width()
		dh = $(this).height()
		
		dl = dpos.left;
		dt = dpos.top;
		dfs = $(this).css("font-size");
		dfs = dfs.substring(0, dfs.length-2);
		
		$(this).width(dw*1.05+'px').height(dh*1.05+'px');
		$(this).css("top",dt*1.05+"px").css("left",dl*1.05+"px" );
		$(this).css("font-size",dfs*1.05+"px");
		
	});
	zoomScroll(dsL, dsT, 1.05, c);
}

function zoomOut(c){
	var sw = $('.zoomable').width();
	var sh = $('.zoomable').height();
	var dsL = $('.dragscroll').scrollLeft();
	var dsT = $('.dragscroll').scrollTop();
	$('.zoomable').width(sw/1.05+'px').height(sh/1.05+'px');
	
	var dw = 0;
	var dh = 0;
	var dl = 0;
	var dt = 0;
	
	$('.droppable').each(function(){						
		var dpos = $(this).position();
		dw = $(this).width()
		dh = $(this).height()
		
		dl = dpos.left;
		dt = dpos.top;
		dfs = $(this).css("font-size");
		dfs = dfs.substring(0, dfs.length-2);

		$(this).width(dw/1.05+'px').height(dh/1.05+'px');
		$(this).css("top",dt/1.05+"px").css("left",dl/1.05+"px" );
		$(this).css("font-size",dfs/1.05+"px");
	});
	zoomScroll(dsL, dsT, 1/1.05, c);
}

function saveDevicePosition(devLeft, devTop, id){
		var mapW  = $('.zoomable').data("width");
		var mapRW  = $('.zoomable').width();
		var param = {};
		param['action'] = 'setDevicePosition';
		param['controller'] = 'Device';
		param['id'] = id;
		param['left'] = devLeft*(mapW/mapRW);
		param['top'] = devTop*(mapW/mapRW);

		$.post("index.php",
			param,
			function(data){
				if(data.message){
					$("#message").html(data.message);
					showMessage();
				}
			},'json'
		).fail(ajaxFail);		
}

jQuery(document).ready(function() {	
	$( document ).tooltip();
	contextMenu();	
	
	$(document).keyup(function(e){
		if(e.keyCode==13){
			$('#submit_button').click();			
		}		
	});

	$( ".unlock" ).draggable(devDragOptions());

////////////////////////////////////////////////////////////////////
	$('#lock').click(function(){		
		$('.unlock').addClass('lock').removeClass('unlock');
		$('.lock').draggable();
		$('.lock').draggable('disable');
		$('.lock').mousedown(function(){
			$('#scroll').removeClass('nochilddrag');
		});		
	});		
	$('#unlock').click(function(){			
		$('.lock').addClass('unlock').removeClass('lock');
		$('.unlock').draggable(devDragOptions());
		$('.unlock').draggable('enable');
		$('.unlock').mousedown(function(){
			$('#scroll').addClass('nochilddrag');
		});
		$('.unlock').mouseup(function(){
			$('#scroll').removeClass('nochilddrag');
		});
	
	});
	$('#zplus').click(function(){
		zoomIn();
	});		
	$('#zminus').click(function(){
		zoomOut();
	});
	$(window).bind('mousewheel', function(e){ 
		if($(e.target).closest('.sidebar, .modal').length) return;
		if(e.originalEvent.wheelDelta /120 > 0) { 
			zoomIn(cursorInMap(e));
		} else{ 
			zoomOut(cursorInMap(e));
		}
	});

	
	var w_height = $(window).height();
	$('#scroll').height(w_height);
	
} );

$(window).on('wheel', function(event){ 
	if($(event.target).closest('.sidebar, .modal').length) return;
	// deltaY obviously records vertical scroll, deltaX and deltaZ exist too 
	if(event.originalEvent.deltaY < 0){ 
	zoomIn(cursorInMap(event));
	} else { 
	zoomOut(cursorInMap(event));
	} 
});
$(window).mouseup(function(){
	$('#scroll').removeClass('nochilddrag');
});

// Підсвітка пристроїв за типом та/або назвою (пошук від 3 символів)
function applyHighlight(){
	var type = $('#type_filter').val() || '';
	var q = $.trim($('#device_search').val() || '').toLowerCase();
	var byName = q.length >= 3;
	var active = (type !== '') || byName;
	var found = 0;

	$('.droppable').each(function(){
		var $d = $(this);
		if(!active){
			$d.removeClass('hl dim');
			return;
		}
		var name = String($d.attr('data-name') || '').toLowerCase();
		var match = (type === '' || String($d.attr('data-type')) === String(type)) && (!byName || name.indexOf(q) !== -1);
		$d.toggleClass('hl', match).toggleClass('dim', !match);
		if(match) found++;
	});

	var $res = $('#search_result');
	if(!active){
		$res.text(q.length > 0 ? 'Введіть ще ' + (3 - q.length) + ' симв. для пошуку' : '');
	}else{
		$res.text('Знайдено: ' + found);
	}
}

function clearHighlight(){
	$('#type_filter').val('');
	$('#device_search').val('');
	applyHighlight();
}

// Прокрутити карту до першого знайденого пристрою
function scrollToFirstMatch(){
	var $el = $('.droppable.hl').first();
	if(!$el.length) return;
	var $sc = $('.dragscroll');
	var pos = $el.position();
	$sc.stop().animate({
		scrollLeft: Math.max(0, pos.left - $sc.width() / 2),
		scrollTop: Math.max(0, pos.top - $sc.height() / 2)
	}, 300);
}

jQuery(document).ready(function() {
	$('#device_search').on('input', applyHighlight).on('keyup', function(e){
		if(e.keyCode == 13){ scrollToFirstMatch(); }
	});
	applyHighlight();
});


/* ---- Стан мережі: перевірка пристроїв з позначкою ping раз на 15 секунд (jQuery, з браузера) ----
   Браузер не вміє ICMP-ping, тому перевіряється відповідь пристрою на HTTP(S)-запит до його IP
   (порт береться з поля "Порт", інакше стандартний 80/443), як у картинки через jQuery:
   - будь-яка відповідь або швидка відмова (RST, 404, помилка сертифіката) - пристрій в мережі;
   - немає відповіді за PING_TIMEOUT - немає зв'язку;
   Обмеження: якщо роутер одразу повертає "host unreachable", браузер бачить швидку відмову,
   і пристрій може показатися як "в мережі". Для надійного ICMP-ping потрібна перевірка на сервері. */
var PING_INTERVAL = 15000;		// як часто перевіряти
var PING_TIMEOUT  = 3000;		// скільки чекати відповіді
var pingState = {};
var pingBusy = false;
var IPV4 = /^(25[0-5]|2[0-4]\d|1?\d?\d)(\.(25[0-5]|2[0-4]\d|1?\d?\d)){3}$/;

// Індикатори на карті поточного поверху
function applyPing(){
	$('.droppable[data-ping]').each(function(){
		var id = this.id.replace('el', '');
		var dot = $(this).find('.pingdot');
		var st = pingState[id];
		var name = $(this).data('name');
		dot.removeClass('up down');
		if(st === true){ dot.addClass('up'); this.title = name + ' - в мережі'; }
		else if(st === false){ dot.addClass('down'); this.title = name + ' - немає зв\'язку'; }
		else this.title = name;
	});
}

// Список пристроїв усього заводу, від яких немає відповіді (під панеллю меню)
function renderOffline(){
	var list = $('#offlineList').empty();
	var n = 0;
	$.each(window.PING_DEVICES || [], function(i, d){
		if(pingState[d.id] !== false) return;
		n++;
		var li = $('<li>').attr('data-id', d.id).attr('data-floor', d.floor);
		li.append($('<span class="offline-name">').text(d.name));
		li.append($('<span class="offline-info">').text(d.floor_name + ' · ' + d.ip));
		list.append(li);
	});
	$('#offlineCount').text(n);
	$('#offlinePanel').toggle(n > 0);
}

// Показати пристрій на карті (за потреби перейти на його поверх)
function focusDevice(id, floor){
	if(String(floor) !== String(currentFloor())){
		var plant = currentPlant();
		window.location.href = window.location.pathname + '?' + (plant !== '' ? 'plant=' + encodeURIComponent(plant) + '&' : '') + 'floor=' + encodeURIComponent(floor) + '&focus=' + encodeURIComponent(id);
		return;
	}
	var el = $('#el' + id);
	if(!el.length) return;
	$('.droppable').removeClass('hl dim');
	el.addClass('hl');
	scrollToFirstMatch();
	setTimeout(function(){ el.removeClass('hl'); }, 4000);
}

// Перевірка одного пристрою: callback(true | false | null)
function pingOne(ip, port, done){
	if(!IPV4.test(ip)){ done(null); return; }
	var host = ip + ((port > 0 && port < 65536) ? ':' + port : '');
	var url = location.protocol + '//' + host + '/favicon.ico?_=' + Date.now() + Math.random();
	var finished = false;
	var img = $('<img>');
	var finish = function(result){
		if(finished) return;
		finished = true;
		clearTimeout(timer);
		img.off().attr('src', '');
		done(result);
	};
	var timer = setTimeout(function(){ finish(false); }, PING_TIMEOUT);
	img.on('load', function(){ finish(true); })
	   .on('error', function(){ finish(true); })
	   .attr('src', url);
}

// Перевіряються всі пристрої заводу (на всіх поверхах)
function pingDevices(){
	var devices = window.PING_DEVICES || [];
	if(pingBusy || document.hidden || !devices.length)
		return;
	pingBusy = true;
	var left = devices.length;
	$.each(devices, function(i, d){
		pingOne(d.ip, d.port, function(res){
			pingState[d.id] = res;
			if(--left === 0){
				pingBusy = false;
				applyPing();
				renderOffline();
			}
		});
	});
}

$(function(){
	// карта перемальовується AJAX-ом - відновлюємо індикатори зі збереженого стану
	var scroll = document.getElementById('scroll');
	if(scroll && window.MutationObserver)
		new MutationObserver(function(){ applyPing(); }).observe(scroll, {childList: true});
	$('#offlineList').on('click', 'li', function(){ focusDevice($(this).data('id'), $(this).data('floor')); });
	var m = /[?&]focus=(\d+)/.exec(window.location.search);
	if(m) setTimeout(function(){ var el = $('#el' + m[1]); if(el.length) focusDevice(m[1], currentFloor()); }, 700);
	setTimeout(pingDevices, 500);
	setInterval(pingDevices, PING_INTERVAL);
	$(document).on('visibilitychange', function(){ if(!document.hidden) pingDevices(); });
});
