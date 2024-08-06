<?php
use app\modules\attendance\models\Event;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\modules\mqtt\widgets\MqttClientWidget;

$machine = $last_event->machineEvent;
?>
<?php Pjax::begin(['id' => 'display']) ?>
<section
	class="info-section d-flex flex-column h-100 justify-content-center bg-white">
	<div class="container-fluid">
		<div class="identity_box">
			<div class='row'>
				<div class="col-md-8">
					<table
						class="table_identity table table-striped table-bordered detail-view"
						width="80%">
						<tbody>
							<tr>
								<td colspan='4'>
								<?php echo $machine;?></td>

							</tr>
							<tr>
								<td>User Name :</td>
								<td><?php echo $last_event->user;?></td>


								<td>Permission :</td>
								<td cl><?php echo $last_event->state;?></td>
							</tr>
							<tr>
								<td>Current Event :</td>
								<td> <?=  $last_event->date?>  <?= $last_event->time?></td>

								<td>Status :</td>
								<td><span
									class="badge bg-<?= $last_event->type == 'In' ? 'success' : 'danger'?>"><?= $last_event->type?> </span>
							
							</tr>
							<?php if ( $last_out ){?>
							<tr>
								<td>Last Event :</td>
								<td><?=   $last_out->date ?>  <?=  $last_out->time?></td>

								<td>Last Event Type:</td>
								<td> <?= $last_out->getType()?></td>
							</tr>
							<?php }?>
							<tr>
								<td>Difference :</td>
								<td><?= $last_event->getEventDiff()?></td>
								<td>Gate No. :</td>
								<td><?= $last_event->machineEvent?></td>
							</tr>
							<tr>
								<td>In Count :</td>
								<td><?= $last_event->getPreviousEventsAll()->andWhere(['type_id' => Event::TYPE_IN])->count()?></td>

								<td>Out Count :</td>
								<td><?= $last_event->getPreviousEventsAll()->andWhere(['type_id' => Event::TYPE_OUT])->count()?></td>
							</tr>

						</tbody>
					</table>
<?php
$this->context->startPanel();
$this->context->addPanel('Events', 'previousEvents', 'Event', $last_event, null, false);
$this->context->endPanel(0, 1);
?>
				</div>
				<div class="col-md-4 text-end">
					<div class="text-center">
				<?php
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
<?php Pjax::end() ?>

<?php

echo MqttClientWidget::widget([
    'events' => $events,
    'pjax' => '#display'
])?>

