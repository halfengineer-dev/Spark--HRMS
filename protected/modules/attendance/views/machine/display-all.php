<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\attendance\models\Event;
use yii\widgets\Pjax;
use yii\helpers\Json;
use app\modules\attendance\assets\MqttAsset;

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

MqttAsset::register($this);
?>

<script type="text/javascript">
  // An mqtt variable will be initialized globally
const events = <?php echo Json::encode($events)?>;
const url = '<?php echo Yii::$app->mqtt->getServerUrlWSS()?>'
const id = 'display-all-<?php echo rand()?>';
// Create an MQTT client instance
const options = {
  // Clean session
  clean: true,
  connectTimeout: 4000,
  // Authentication
  clientId: id,
//  username: 'emqx_test',
//  password: 'emqx_test',
}

const client  = mqtt.connect(url, options)
client.on('connect', function () {

   console.log('Connected')

   
   //subscribe events
   console.log(events)
   events.forEach(function (event, index) {
   client.subscribe(event, function (err) {
        if (!err) {
          console.log('subscribed :' + event);
          // Publish a message to a topic
          //client.publish(event, event + ':subscribed ' +  id);
        }
      })
    });
    //client connect done
});

client.on('error', function (error) {
  console.log(error)
})

client.on('disconnect', function () {
  console.log('disconnect')
})

// Receive messages
client.on('message', function (topic, message) {
  // message is Buffer
  console.log(topic.toString() + ' : received' + message.toString())
  
  //client.end()
  $.pjax.reload({container: '#display', async: false});
  //window.location.reload();
})

</script>