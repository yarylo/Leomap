{literal}
<script>
jQuery(document).ready(function() {	
	$('#Sex, #id_Education, #id_Invalid, #id_Military').addClass('required');	
	
	$('.required').on('change',function() {
		validForm('no','notvalid');
	});	
	

    var nameCounter = 'a';	
    var counter = {/literal}{$count+1}{literal};	
	var language = $('#id_Language').html();
	var languageLevel = $('#id_LanguageLevel').html();
	
    $("#addLanguageButton").click(function () {	
		if(counter>10){
				alert("Дозволено тільки 10 полів для вибору мови");
				return false;
		} 	
		var newTextBoxDiv = $(document.createElement('div'))
			 .attr("id", 'TextBoxDiv' + counter).attr("class", 'form-group col-md-10 row');                
           
		newTextBoxDiv.after().html('<div class="input-group"><div for="id_Language" class="input-group-prepend col-md-2">'+
					'<span class="input-group-text col-md-12">Мова</span>'+
				'</div>'+
				'<select name="id_Language['+ nameCounter +']" class="form-control inputData col-md-4" id="id_Language">'+
					''+ language +''+
				'</select>'+
				'<div for="id_LanguageLevel" class="input-group-append col-md-2">'+
					'<span class="input-group-text col-md-12">Рівень</span>'+
				'</div>'+
				'<select name="id_LanguageLevel['+ nameCounter +']" class="form-control inputData col-md-4" id="id_LanguageLevel">'+
					''+ languageLevel +''+
				'</select></div>');            
		newTextBoxDiv.insertBefore("#addLanguage");				
		counter++;
		nameCounter = nameCounter+'a';
     });
     $("#removeLanguageButton").click(function () {
		counter--;			   
		if(counter==1){
			alert("Немає більше полів для видалення");
			return false;
		}			
			del('Employee', 'LanguageSkills', ''+ $("#TextBoxDiv" + counter).data("id") +'', '1', 'false');
			$("#TextBoxDiv" + counter).remove();						
			
     });		 
	 
  });
  
</script>
{/literal}
<div class="form-horizontal row" id="" name="">
	<div class="input-group form-group col-md-6">
			<input type="text" class="form-control inputData" placeholder="Вкажіть персональний номер" aria-label="PersonalNumber" name="PersonalNumber" id="PersonalNumber" value="{if isset($resp.PersonalNumber)}{$resp.PersonalNumber}{/if}">
	</div>
	<div class="input-group form-group col-md-12">
		<input type="text" class="form-control inputData required" placeholder="Прізвище" aria-label="LastName"  name="LastName" id="LastName" value="{if isset($resp.LastName)}{$resp.LastName}{/if}">
		<input type="text" class="form-control inputData required" placeholder="Імя" aria-label="FirstName"  name="FirstName" id="FirstName" value="{if isset($resp.FirstName)}{$resp.FirstName}{/if}">
		<input type="text" class="form-control inputData" placeholder="По-батькові" aria-label="SurName"  name="SurName" id="SurName" value="{if isset($resp.SurName)}{$resp.SurName}{/if}">
	</div>
	<div class="form-group col-md-12">
		<input type="text" class="form-control inputData" placeholder="Адреса" aria-label="Address"  name="Address" id="Address" value="{if isset($resp.Address)}{$resp.Address}{/if}">
	</div>	
	<div class="input-group form-group col-md-12">
		<input type="text" class="form-control inputData" placeholder="Телефон" aria-label="Phone1"  name="Phone1" id="Phone1" value="{if isset($resp.Phone1)}{$resp.Phone1}{/if}">
		<input type="text" class="form-control inputData" placeholder="Телефон 2" aria-label="Phone2"  name="Phone2" id="Phone2" value="{if isset($resp.Phone2)}{$resp.Phone2}{/if}">
		<input type="text" class="form-control inputData" placeholder="Email" aria-label="Email"  name="Email" id="Email" value="{if isset($resp.Email)}{$resp.Email}{/if}">
	</div>
	<div class="input-group form-group col-md-12">		
		<textarea type="text" class="form-control inputData" placeholder="Коментар" aria-label="Comment"  name="Comment" id="Comment">{if isset($resp.Comment)}{$resp.Comment}{/if}</textarea>
	</div>
	<div class="input-group form-group col-md-7">
		<div for="Sex" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Стать</span></div>
		{html_options name=Sex options=$sex selected=$resp.Sex id=Sex class="form-control inputData"}
	</div>
	<div class="input-group form-group col-md-7">
		<div for="id_Education" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Освіта</span></div>
		{html_options name=id_Education options=$edu selected=$resp.id_Education id=id_Education class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Education','Education')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>
	<div class="input-group form-group col-md-4">
		<input type="text" class="form-control inputData" placeholder="Стаж роботи" aria-label="Stage"  name="Stage" id="Stage" value="{if isset($resp.Stage)}{$resp.Stage}{/if}">
	</div>
	<div class="input-group form-group col-md-7">
		<div for="id_Invalid" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Інвалідність</span></div>
		{html_options name=id_Invalid options=$inv selected=$resp.id_Invalid id=id_Invalid class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Invalid','Invalid')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>	
	<div class="input-group form-group col-md-7">
		<div for="id_Military" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Військова зобов'язаність</span></div>
		{html_options name=id_Military options=$mil selected=$resp.id_Military id=id_Military class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Military','Military')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>	
	<div class="input-group form-group col-md-7">
		<div for="id_Position" class="input-group-prepend col-md-6"><span class="input-group-text col-md-12">Посада</span></div>
		{html_options name=id_Position options=$pos selected=$resp.id_Position id=id_Position class="form-control inputData"}
		<span class="action" onclick="refreshSelect('id_Position','id_Position')" title="Оновити"><i class="fa fa-refresh "></i></span>
	</div>
	{if !empty($langSkills)}
	{$i=1}
	{foreach from=$langSkills key=k item=ls}
	<div id="TextBoxDiv{$i}" class="form-group col-md-10 row" data-id="{$ls.id}">
		<input type="hidden" name="language[{$k}]" class="inputData" id="language{$k}" value="{if isset($ls.id)}{$ls.id}{/if}">
		<div class="input-group">
			<div for="id_Language" class="input-group-prepend col-md-2">
				<span class="input-group-text col-md-12">Мова</span>
			</div>
			{html_options name="id_Language[$k]" options=$lang selected=$ls.id_Language id=id_Language class='form-control inputData col-md-4'}
			<div for="id_LanguageLevel" class="input-group-append col-md-2">
				<span class="input-group-text col-md-12">Рівень</span>
			</div>
			{html_options name="id_LanguageLevel[$k]" options=$langLevel selected=$ls.id_LanguageLevel id=id_LanguageLevel class="form-control inputData col-md-4"}
		</div>		
	</div>
	{$i= $i+1}
	{/foreach}
	{else}
	<div class="form-group col-md-10 row">
		<div class="input-group">
			<div for="id_Language" class="input-group-prepend col-md-2">
				<span class="input-group-text col-md-12">Мова</span>
			</div>
			{html_options name="id_Language[]" options=$lang id=id_Language class='form-control inputData col-md-4'}
			<div for="id_LanguageLevel" class="input-group-append col-md-2">
				<span class="input-group-text col-md-12">Рівень</span>
			</div>
			{html_options name="id_LanguageLevel[]" options=$langLevel id=id_LanguageLevel class="form-control inputData col-md-4"}
		</div>		
	</div>
	{/if}
	<div id="addLanguage"></div>
	<div class="form-group col-md-2 row">
		<button class="btn btn-success addLanguage" id="addLanguageButton" type="button"><i class="fa fa-plus"></i></button>		
		<button class="btn btn-danger addLanguage" id="removeLanguageButton" type="button"><i class="fa fa-trash"></i></button>
	</div>
	
	
	<input type="hidden" name="controller" class="inputData" id="controller" value="Employee">
	<input type="hidden" name="refreshTab" class="inputData" id="refreshTab " value="{$divID}">
	<input type="hidden" name="id" class="inputData" id="id" value="{if isset($resp.id)}{$resp.id}{/if}">
</div>