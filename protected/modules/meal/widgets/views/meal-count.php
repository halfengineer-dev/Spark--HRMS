<?php
use yii\helpers\Url;

?>
<style>
.meal-count a.font12 {
	font-size: 15px !important;
}

.meal-count a {
	display: block;
	height: 30px !important;
	line-height:;
	padding: 0 10px !important;
	font-size: 10px !important;
	color: #fff !important;
	margin-right: 0px !important;
	overflow: hidden;
	background: #f25022;
	font-weight: 400;
	display: flex;
	justify-content: center;
	align-items: center;
}

#data-count {
	font-weight: 800;
	font-size: 18px;
	padding-left: 2px;
}
</style>
<div class="float-start">


	<span id="timer-run" class="d-flex meal-count  text-center">
		
			<a
				href="<?= Url::toRoute(['/meal/default/machine','id'=>$meal->id])?>"
				class="font12"> Availability for lunch: <span id="data-count"><?= $data['availability']?></span>
			</a>
	
	</span>


</div>

<script>

function updateCount() {
        		$.ajax({
                   url  : "<?=Url::toRoute(['/meal/record/consumer-count'])?>",
                	type : "GET",
                   success : function( response ) {
					$("#data-count").text(response.availability);
				}
      				});
      				window.setTimeout(updateCount,100000);
}
window.setTimeout(updateCount,100000);

</script>