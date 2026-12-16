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

function add(divID, validFunction){
	var refresh = $('#refresh').val();
	
	if(window[validFunction]('submit','required') == true){
		var param ={};
		param['action']='add';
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
		}
	);
	setTimeout(function()
	{
		$('#addEdit').modal();
		contextMenu();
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
		refresh: refresh		
	},
	function(data){
		if(param == 1 && refresh == true){
			$("#scroll").html(data.main);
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
//	document.oncontextmenu = function(){return false;};
	$(document).mouseup(function(e){
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(150);
		$('.menuContext').removeClass('contM');
		$(this).addClass('contM');
	});
	$(document).keyup(function(e){
		if(e.keyCode==27){
			$('.menuContext').removeClass('contMenuActive');
			$('#contMenu').hide(150);
		}
	});
	$(document).scroll(function(e){		
		$('.menuContext').removeClass('contMenuActive');
		$('#contMenu').hide(150);
	});

	$('.menuContext').dblclick(function(event){
		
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

	});
	
/*	
	$('.menuContext').mouseup(function(event){
	
		if( event.button == 2 ) {			
			$('.menuContext').removeClass('contMenuActive');
			$(this).addClass('contMenuActive');
			$('#contMenu').hide(150);
			var list = '';
			if($('.menuContext').data("uview"))
				list +='<li onclick=view("Employee","Employee","'+$(this).data("uview")+'")><i class="fa fa-eye "></i> Переглянути користувача</li>';
			if($('.menuContext').data("uedit"))
				list+='<li onclick=edit("Employee","Employee","'+$(this).data("uedit")+'")><i class="fa fa-id-card"></i> Редагувати користувача</li>';
			if($('.menuContext').data("eedit"))
				list+='<li onclick=edit("'+$(this).data("controller")+'","'+$(this).data("action")+'","'+$(this).data("eedit")+'")><i class="fa fa-edit"></i> Редагувати</li>';
			if($('.menuContext').data("eadd"))
				list+='<li onclick=edit("EventHistory","EventHistory","","'+$(this).data("eadd")+'","false")><i class="fa fa-calendar-plus-o"></i> Запланувати подію</li>';
			if($('.menuContext').data("edel"))
				list+='<li onclick=del("'+$(this).data("controller")+'","'+$(this).data("action")+'","'+$(this).data("edel")+'")><i class="fa fa-trash"></i> Видалити</li>';
			
			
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
				var m_posY = event.pageY - $(document).scrollTop();

				if((m_posX + m_width) > w_width){
					m_posX = m_posX - m_width;
				}
				if((m_posY + m_height) > w_height){
					m_posY = m_posY - m_height;		
				}
				$('.contMenu').css('top',m_posY);
				$('.contMenu').css('left',m_posX);
			}, 150);
			return false;
		}
		return true;
	});
*/
	
}

jQuery(document).ready(function() {	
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

} );
