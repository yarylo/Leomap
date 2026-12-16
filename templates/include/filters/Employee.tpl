{literal}
<script>
jQuery(document).ready(function() {	
	$('.filter').on('change',function() {
		refreshTab('Employee');
	});	
});
</script>
{/literal}
<form class="form-inline col-md-12 row" id="" name="">
<div class="col-md-3">
	<input type="text" class="form-control filter" placeholder="Прізвище" aria-label="LastName"  name="LastName" id="LastName" value="{if isset($response.LastName)}{$response.LastName}{/if}">
	<input type="text" class="form-control filter" placeholder="Ім'я" aria-label="FirstName"  name="FirstName" id="FirstName" value="{if isset($response.FirstName)}{$response.FirstName}{/if}">
</div>
<div class="col-md-9 row">
	{html_options name=PersonalNumber options=$PersonalNumber selected=$response.PersonalNumber class="form-control col-sm-3 filter"}
	{html_options name=id_Education options=$edu selected=$response.id_Education class="form-control col-sm-3 filter"}
	{html_options name=id_Military options=$mil selected=$response.id_Military class="form-control col-md-3 filter"}
	{html_options name=Sex options=$sex selected=$response.Sex class="form-control col-md-3 filter"}
	{html_options name=id_Invalid options=$inv selected=$response.id_Invalid class="form-control col-md-3 filter"}
	{html_options name=id_Department options=$dep selected=$response.id_Department class="form-control col-md-3 filter"}
	{html_options name=id_Position options=$pos selected=$response.id_Position class="form-control col-md-3 filter"}
</div>
</form>