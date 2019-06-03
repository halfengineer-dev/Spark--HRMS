<?php use app\modules\pms\models\Timer;
use yii\helpers\Url;
?>
<?php $timer_state = Timer::getTimerState($model); ?>
<div class="col-md-2">
	<!--<div class="row">-->
	<div class="input-group">
		<input type="text" placeholder="00:00:00" class="timer"
			id="event-title" data-toggle="tooltip"
			title="<?php echo $model;?>"
			data-placement="bottom" name="timer"
			value="<?php echo isset($work_time) ? $work_time : null; ?>">
		<div class="input-group-btn">
			<button id="event-add" type="button"
				class="btn dropdown-toggle vd_bg-red vd_white start-timer-btn">
				<i class="fa fa-play fa-fw"></i>
			</button>
			<button id="event-add" type="button"
				class="btn dropdown-toggle vd_bg-red vd_white remove-timer-btn hidden">
				<i class="fa fa-stop fa-fw"></i>
			</button>

		</div>
		<!-- /btn-group -->
	</div>
	<div class="clearfix"></div>
	<small style="color: grey; margin-left: 15px;">Keep the page open.</small>
</div>

<script>

<?php if ($timer_state != null &&  $timer_state == Timer::STATE_START ) {?>
		start(false);
<?php }?>


function update()
{
	 $.ajax({
         'url': '<?php echo Url::toRoute(['timer/update','id'=>$model->id])?>',
         'success':function(response) {
				console.log(response);
				//window.alert("Timer has started");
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
       
		$('.start-timer-btn').addClass('hidden');
		$('.remove-timer-btn').removeClass('hidden');

		if($bool) {
		 $.ajax({
	            'url': '<?php echo Url::toRoute(['timer/start','id'=>$model->id])?>',
	            'success':function(response) {
					console.log(response);
					$("#timer-run").html(response.html);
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
		$('.remove-timer-btn').addClass('hidden');
		$('.start-timer-btn').removeClass('hidden');
		$('.pause-timer-btn, .resume-timer-btn').addClass('hidden');
		 $.ajax({
	            'url': '<?php echo Url::toRoute(['timer/stop','id'=>$model->id])?>',
	            'success':function(response) {
	            	$("#timer-run").html(response.html);
	            	location.reload();
					console.log(response);
	                }
	        });
		

}

function resume() {
	$('.timer').timer('resume');
	$('.resume-timer-btn').addClass('hidden');
	$('.pause-timer-btn, .remove-timer-btn').removeClass('hidden');
}

function pause(){
	$('.timer').timer('pause');
	$('.pause-timer-btn').addClass('hidden');
	$('.resume-timer-btn').removeClass('hidden');
}

(function(){
	var hasTimer = false;
	// Init timer start
	$('.start-timer-btn').on('click', function(){
		start(true);
	});

	// Init timer resume
	$('.resume-timer-btn').on('click', function(){
		resume();
	});

	// Init timer pause
	$('.pause-timer-btn').on('click', function(){
		pause();
	});

	// Remove timer
	$('.remove-timer-btn').on('click', function(){
		stop();
	});

	// Additional focus event 
	$('.timer').on('focus', function() {
		if(hasTimer) {
			$('.pause-timer-btn').addClass('hidden');
			$('.resume-timer-btn').removeClass('hidden');
		}
	});

	// Additional blur event 
	$('.timer').on('blur', function() {
		if(hasTimer) {
			$('.pause-timer-btn').removeClass('hidden');
			$('.resume-timer-btn').addClass('hidden');
		}
	});
})();


</script>





