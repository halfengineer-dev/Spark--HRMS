<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\attendance\models\Event;

?>
<section
	class="info-section d-flex flex-column h-100 justify-content-center bg-white">
	<div class="container-fluid">
		<div class="identity_box">
			<div class='row'>
				<div class="col-md-6">
					<table class="table_identity" width="80%">
						<tbody>
							<tr>
								<td>User Name :</td>
								<td><?php echo $last_event->user->full_name;?></td>
							</tr>
							<tr>
								<td>Department :</td>
								<td><?php echo $last_event->user->department;?></td>
							</tr>
							<tr>
								<td>Permission :</td>
								<td><?php echo $last_event->state;?></td>
							</tr>
							<tr>
								<td>Status :</td>
								<td><span
									class="badge badge-<?= $last_event->type == 'In' ? 'success' : 'danger'?>"><?= $last_event->type?></span></td>
							</tr>
							<tr>
								<td>Date :</td>
								<td><?= Yii::$app->formatter->asDate($last_event->date,'d-M-Y')?></td>
							</tr>
							<tr>
								<td>Time :</td>
								<td><?= $last_event->time?></td>
							</tr>
							<tr>
								<td>In Count :</td>
								<td><?= $last_event->getPreviousEventsAll()->andWhere(['type_id' => Event::TYPE_IN])->count()?></td>
							</tr>
							<tr>
								<td>Out Count :</td>
								<td><?= $last_event->getPreviousEventsAll()->andWhere(['type_id' => Event::TYPE_OUT])->count()?></td>
							</tr>
							<tr>
								<td>Gate No. :</td>
								<td><?= $last_event->machineEvent?></td>
							</tr>
						</tbody>
					</table>

				</div>
				<div class="col-md-6 text-right">
					<div class="identity_img">
				<?php
    $model = $last_event->machineEvent;
    echo Html::img($last_event->user->getImageUrl(650), [
        'class' => 'img-fluid',
        'alt' => $last_event->user
    ])?>
				</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script>

function updateEventStatus() {

        		$.ajax({
                   url  : "<?=Url::toRoute(['machine/last-event','id' => $model->id,'event_id' => $last_event->id])?>",
                	type : "GET",
                   success : function( response ) {
        					if ( response.status == "NOK" ) {
        						window.location.reload();
        					}
        					else
        					{
        						window.setTimeout(updateEventStatus,2000);
        					}
        				}
      				});
      				

}

window.setTimeout(updateEventStatus,5000);

</script>