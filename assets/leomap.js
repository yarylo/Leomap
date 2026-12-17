function refreshTab(tab_ID, page){
	var param ={};
	if(page>0){
		param['page']=page;
	}			
	param['controller']='App';
	param['action']='refreshTab';
	param['tab']=tab_ID;
	$('.filter').each(function(){			
		var name = $(this).attr('name');			
		param[name]=$(this).val();
	});
	$.post("index.php",
		param,	
		function(data){
			$('#scroll').html(data.main);
		},'json'
	);	
	
	setTimeout(function()
	{
		contextMenu();		
	}, 700);

}

function currentFloor(){
	return $('#floor_select').length ? $('#floor_select').val() : '';
}

function changeFloor(id){
	window.location.href = window.location.pathname + '?floor=' + encodeURIComponent(id);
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
	}).fail(function(){
		$('#submit_button').prop('disabled', false);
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
			setTimeout(function(){ window.location.href = window.location.pathname; }, 800);
		}
	}, 'json');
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
		);		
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
	).fail(function(xhr){
		$("#message").html("Не вдалося відкрити форму (помилка сервера " + xhr.status + ")");
		showMessage();
	});
}
function view(Controller, TAB, id){	
	$.post("index.php",
	{
		controller: Controller,
		action: 'view',
		TAB: TAB,
		id: id,
		id_Employee:id
	},
		function(data){
			$("#addEdit").html(data);
		}
	);
	setTimeout(function()
	{
		$('#addEdit').modal();
	}, 700);	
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
	);
	if(param != 1){
		setTimeout(function()
		{
			$('#delete').attr("onClick","del('" + Controller + "', '" + refreshDiv + "', '" + ID + "','1')");	
			$('#addEdit').modal();	
		}, 200);	
	}
}

function search(Controller,action,name, id){
	if(name.length>1){
		$( "#Employee" ).autocomplete({
			minLength: 0,
			source: "index.php?controller=Employee&action=searchEmployee&name="+ $("#Employee").val(),
			focus: function( event, ui ) {
				$( "#Employee" ).val( ui.item.name);
				return false;
			},
			select: function( event, ui ) {
				$( "#Employee" ).val( ui.item.name );
				$( "#id_Employee" ).val( ui.item.id );
				return false;
			}
		})
		.autocomplete( "instance" )._renderItem = function( ul, item ) {
			return $( "<li>" )
			.append( "<div>" + item.name + "</div>" )
			.appendTo( ul );
		};
	}else {
		$.post("index.php",
		{
			controller: Controller,
			action: action,
			name: name,
			id: id
		},
		function(data){
			$("#Employee").val(data.name);
			$("#id_Employee").val(data.id);
		},'json'
		);
	}	
}

function refreshSelect(select_ID, select_tab){
	var param ={};
	param['controller']='App';
	param['action']='getSelect';
	param['select_tab']=select_tab;		

	if(select_tab=='Boss')
		param['id'] = $("#id_Position").val();	

	$.post("index.php",
		param,	
		function(data){
			$('#'+select_ID+'').html(data);
		}
	);
}


function clearInput (element_id, tab){
	$("."+element_id).val('')
	refreshTab(tab);
	contextMenu();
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
	$(document).mouseup(function(e){
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(1);
		$('.menuContext').removeClass('contM');
		$(this).addClass('contM');
	});
	$(document).keyup(function(e){
		if(e.keyCode==27){
			$('.menuContext').removeClass('contMenuActive');
			$('#contMenu').hide(1);
		}
	});
	$(document).scroll(function(e){		
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(1);
	});
	

	$('.menuContext').mouseup(function(event){
		setTimeout(function(){$('#messageContainer').hide('fade');}, 100);
	
		if( event.button == 2 ) {			
			$('.menuContext').removeClass('contMenuActive');			
			$('#contMenu').hide(1);
		
			$(this).addClass('contMenuActive');
			$('#contMenu').hide(150);
			var list = '';
			if($('.menuContext').data("lock"))
				list+='<li onclick=lock("'+$(this).attr('id')+'")><i class="fa fa-lock"></i> Заблокувати</li>';
			if($('.menuContext').data("unlock"))
				list+='<li onclick=unlock("'+$(this).attr('id')+'")><i class="fa fa-unlock"></i>Розблокувати</li>';
			if($('.menuContext').data("add"))
				list+='<li onclick=edit("'+$(this).data("controller")+'","'+$(this).data("action")+'","","'+$(this).data("add")+'","false")><i class="fa fa-calendar-plus-o"></i> Запланувати подію</li>';
			if($('.menuContext').data("edit"))
				list+='<li onclick=edit("'+$(this).data("controller")+'","'+$(this).data("action")+'","'+$(this).data("edit")+'","","false")><i class="fa fa-edit"></i> Редагувати</li>';
			if($('.menuContext').data("del"))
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

function zoomIn(){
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
	$('.dragscroll').scrollLeft(dsL*1.05);
	$('.dragscroll').scrollTop(dsT*1.05);
}

function zoomOut(){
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
	$('.dragscroll').scrollLeft(dsL/1.05);
	$('.dragscroll').scrollTop(dsT/1.05);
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
		);		
}

jQuery(document).ready(function() {	
	$( document ).tooltip();
	contextMenu();	
	
	$(".logo").height($(".header").height());
	
	// windows hash
	var hash = window.location.hash;	
	
	if (hash){	
		$('#nav-'+hash.substring(1)).click();	
		refreshTab(hash.substring(1));
	}

	$('.nav a').click(function (e) {		
		refreshTab(this.hash.substring(1));
		window.location.hash = this.hash;
	});
	// end windows hash
	$(document).keyup(function(e){
		if(e.keyCode==13){
			$('#submit_button').click();			
		}		
	});

	$( ".unlock" ).draggable(devDragOptions());

	$('.unlock').mousedown(function(e)
    {
		var zpos = $('.zoomable').position();
		var zx = zpos.left;
		var zy = zpos.top;
	});
	
	
	$( ".droppable" ).droppable({
		accept: ".unlock",
		drop: function( event, ui ) {			
			if($(this).hasClass('droppable')){
				if($(ui.draggable).hasClass('dropped')){
					var devPos = $(ui.draggable).position();					
				}else{			
//					$(this).append($(ui.draggable));
//					$($(ui.draggable)).css("top","auto").css("bottom","10px").css("left","0px" ).addClass('dropped');
				}				
			}
			$('#scroll').removeClass('nochilddrag');
		},
		out: function( event, ui ) {
			var posPar = $(this).parent().position();
			var pos = $(this).position();
			var x = posPar.left + pos.left;
			var y = posPar.top + pos.top;
//					alert('Parent:left='+posPar.left+'; top='+posPar.top+'  Item: left='+pos.left+'; top='+pos.top);
//			$('#zoomable').append($(ui.draggable));
//			$($(ui.draggable)).css("top",y+"px").css("left",x+"px" ).removeClass('dropped');
		},
	});
	
////////////////////////////////////////////////////////////////////
	$('#lock').click(function(){		
		$('.unlock').addClass('lock').removeClass('unlock');
		$('.lock').draggable();
		$('.lock').draggable('disable');
		$('#scroll').removeClass('nochilddrag');
		$('#scroll').removeClass('nochilddrag');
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
		if(e.originalEvent.wheelDelta /120 > 0) { 
			zoomIn();
		} else{ 
			zoomOut();
		}
	});

	
	var w_height = $(window).height();
	$('#scroll').height(w_height-20);
	
} );

$(window).on('wheel', function(event){ 
	// deltaY obviously records vertical scroll, deltaX and deltaZ exist too 
	if(event.originalEvent.deltaY < 0){ 
	zoomIn();
	} else { 
	zoomOut();
	} 
});
$(window).mouseup(function(){
	$('#scroll').removeClass('nochilddrag');
});

// Панель керування: перетягування та згортання (положення запам'ятовується в браузері)
jQuery(document).ready(function() {
	var $panel = $('.controll-map');
	if(!$panel.length) return;

	function store(key, val){ try{ localStorage.setItem(key, val); }catch(e){} }
	function load(key){ try{ return localStorage.getItem(key); }catch(e){ return null; } }

	function clamp(){
		var maxL = Math.max(0, $(window).width() - $panel.outerWidth());
		var maxT = Math.max(0, $(window).height() - $panel.outerHeight());
		var pos = $panel.position();
		$panel.css({
			left: Math.min(Math.max(0, pos.left), maxL) + 'px',
			top: Math.min(Math.max(0, pos.top), maxT) + 'px'
		});
	}

	var saved = load('leomap_panel_pos');
	if(saved){
		try{
			var p = JSON.parse(saved);
			$panel.css({left: p.left + 'px', top: p.top + 'px'});
		}catch(e){}
	}
	if(load('leomap_panel_collapsed') == '1'){
		$panel.addClass('collapsed');
	}
	clamp();

	$panel.draggable({
		handle: '.panel-head',
		cancel: '.panel-toggle, .panel-nav a',
		containment: 'window',
		stop: function(){
			var pos = $panel.position();
			store('leomap_panel_pos', JSON.stringify({left: Math.round(pos.left), top: Math.round(pos.top)}));
		}
	});

	$('#panelToggle').on('click', function(){
		$panel.toggleClass('collapsed');
		store('leomap_panel_collapsed', $panel.hasClass('collapsed') ? '1' : '0');
		clamp();
	});

	$(window).on('resize', clamp);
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
