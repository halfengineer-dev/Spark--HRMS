<?php
?>
<div
	class="pattern-bgimg  d-flex align-items-center h-100 justify-content-center">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-12 text-center">
				<div class="bg-color">
					<h1 class="mb-3">Excited about today’s menu?</h1>
					<h4 class="mb-5">We are working hard to offer you the best food!</h4>
					<h4 class="mb-0" id='content'> <span id='timer' class="count-down-timer"> </span>
					</h4>
				</div>
			</div>

		</div>
	</div>
</div>
<script>
		var c = <?=$model->getStartTime();?>;
        var t;
        timedCount();
        function timedCount()
		{

        	var hours = parseInt( c / 3600 ) % 24;
        	var minutes = parseInt( c / 60 ) % 60;
        	var seconds = c % 60;

        	var result = (hours < 10 ? "0" + hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes) + ":" + (seconds  < 10 ? "0" + seconds : seconds);
            
        	$('#timer').html(result);
            if(c == 0 )
			{
			   $('#timer').html();
			   $('#timer').addClass('d-none');
			   clearTimeout(t);
			}
            c = c - 1;
            t = setTimeout(function()
			{ 
			   timedCount()
			}, 1000);
        }
        
      
	</script>