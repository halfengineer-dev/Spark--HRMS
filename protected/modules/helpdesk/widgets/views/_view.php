<?php
use app\modules\helpdesk\assets\HelpdeskAsset;
use app\modules\helpdesk\models\Timer;
use yii\helpers\Url;
?>
<?php 
HelpdeskAsset::register(\Yii::$app->getView());
$timer_state = $model->activeTimer;

?>

	<div class="input-group">
		<input type="text" placeholder="00:00:00" class="timer"
			id="event-title" data-bs-toggle="tooltip" title="<?php echo $model;?>"
			data-placement="bottom" name="timer"
			value="<?php echo isset($work_time) ? $work_time : null; ?>">
		<div class="input-group-btn">
			<button id="event-add" type="button"
				class="btn dropdown-toggle bg-danger text-white start-timer-btn">
				<i class="fa fa-play fa-fw"></i>
			</button>
			<button id="event-add" type="button"
				class="btn dropdown-toggle bg-danger text-white remove-timer-btn d-none">
				<i class="fa fa-stop fa-fw"></i>
			</button>

		</div>

	</div>
	<div class="clearfix"></div>
	<small>Keep the page open.</small>
	<br>
	<br>


<script>
$( document ).ready(function() {
	<?php

if ($timer_state != null && $timer_state->state_id == Timer::STATE_START) {
    ?>
    		start(false);
    <?php }?>

});

function update()
{
	 $.ajax({
         'url': '<?php echo Url::toRoute(['timer/update','id'=>$model->id])?>',
         'success':function(response) {
				console.log(response);
				
             }
     });
	setTimeout(function(){update();},(5*60*1000));
}

function start($bool)
{
		var start_time = $('.timer').val();
		var start_time_seconds = new Date('1970-01-01T' + start_time + 'Z').getTime() / 1000;
		
		hasTimer = true;
		$('.timer').timer({
			format: '%H:%M:%S',
			editable: true,
			seconds : start_time_seconds
        });
       
		$('.start-timer-btn').addClass('d-none');
		$('.remove-timer-btn').removeClass('d-none');
		
		if($bool) {
		 $.ajax({
	            'url': '<?php echo Url::toRoute(['timer/start','id'=>$model->id])?>',
	            'success':function(response) {
					console.log(response);
					//$("#timer-run").html(response.html);
					//window.alert("Timer has started");
	                }
	        });
		}
		 update();
}

function stop(){
	
		hasTimer = false;
		var time = $('.timer').val();
		$('.timer').timer('remove');
		$('.remove-timer-btn').addClass('d-none');
		$('.start-timer-btn').removeClass('d-none');
		 $.ajax({
	            'url': '<?php echo Url::toRoute(['timer/stop','id'=>$model->id])?>',
	            'success':function(response) {
	            	//$("#timer-run").html(response.html);
	            	//location.reload();
					console.log(response);
	                }
	        });
		

}

(function(){
	var hasTimer = false;
	// Init timer start
	$('.start-timer-btn').on('click', function(){
	//	alert("kh");
		start(true);
	});

	// Remove timer
	$('.remove-timer-btn').on('click', function(){
		stop();
	});


})();


</script>





