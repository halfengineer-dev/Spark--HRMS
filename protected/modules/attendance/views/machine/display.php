<?php
use yii\helpers\Html;
use yii\helpers\Url;

?>
<section
	class="info-section d-flex flex-column h-100 justify-content-center bg-white">
	<div class="container">
		<div class="identity_box">
			<div class='row'>
				<div class="col-md-6">
					<h2><?php echo $last_event->user->full_name;?></h2>
					<h4><?php echo $last_event->user->department;?></h4>
					<span
						class="badge badge-<?= $last_event->type == 'In' ? 'success' : 'danger'?>"><?= $last_event->type?></span>
					<p class="mt-2">Time : <?= $last_event->time?></p>
				</div>
				<div class="col-md-6 text-right">
                      <?php

                    echo Html::img($last_event->user->getImageUrl(150), [
                        'class' => 'img-fluid',
                        'alt' => $last_event->user
                    ])?>
				</div>
			</div>
		</div>
	</div>
</section>
<script>

function updateEventStatus() {

        		$.ajax({
                   url  : "<?=Url::toRoute(['machine/get-last-event','machine_id' => $model->id,'event_id' => $last_event->id])?>",
                	type : "GET",
                   success : function( response ) {
					if ( response.status == "NOK" ) {
						window.location.href = "<?= Url::toRoute(['machine/display','id'=> $model->id]) ?>?'event'="+response.event_id;
					}
				}
      				});

}
var handle = window.setInterval(updateEventStatus,10000);

</script>