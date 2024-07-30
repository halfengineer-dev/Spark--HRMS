<?php
use yii\widgets\Pjax;

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>XS-App</title>
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/css/welcome-page.css')?>">
</head>

<body>
<?php Pjax::begin(['id' => 'display']) ?>
	<div class="attendance-wrap">
		<div class="bg-white top_box">
			<div class="logo">
				<img src="<?=$this->theme->getUrl('img/logo.png')?>" alt="logo">
			</div>
			<h1 class="sub-title">
				Welcome to <strong class="company-name"><?= $model->company?></strong>
			</h1>

			<div class="time-wrap" id="clock">
				<script>
function startTime() {
  const today = new Date();
  let h = today.getHours();
  let m = today.getMinutes();
  let s = today.getSeconds();
  m = checkTime(m);
  s = checkTime(s);
  clock = document.getElementById('clock');
  if ( clock )
  {
  	document.getElementById('clock').innerHTML =  h + ":" + m + ":" + s;
  	setTimeout(startTime, 1000);
  }
}

function checkTime(i) {
  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
  return i;
}
startTime();
</script>
			</div>


		</div>

		<div class="day-wrap d-flex flex-column justify-content-between">
			<div class="date text-white"> <?= date("l") .'&nbsp;' . $model->date?></div>
			<marquee class="gate-no text-white">Gate No.<?= $model->gate_no?></marquee>

			<div class="copyright-text pb-3 text-white font-600">
				© 2024 <a href="/" class="text-blue">jiWebTech Technologies LLP </a>
				| All Rights Reserved. | Hosted By <a
					href="https://jiwebhosting.com" class="text-blue">jiWebHosting.com
				</a>
			</div>

		</div>

	</div>
	<?php Pjax::end() ?>

	<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
	<script>
  // An mqtt variable will be initialized globally
  //const mqtt = require('mqtt')
const pageUrl = '<?php echo $model->getUrl('display')?>';  
const url = '<?php echo Yii::$app->mqtt->getServerUrlWSS()?>'
const id = 'display<?php echo $model->getClientID()?>';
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
  
  // Subscribe to a topic
  event = '<?php echo $model->getEventId()?>';
  	
  client.subscribe(event, function (err) {
    if (!err) {
      console.log('subscribed :' + event);
      // Publish a message to a topic
      //client.publish(event, 'Hello from' +  id);
    }
  })
})
client.on('error', function (error) {
  console.log(error)
})
client.on('disconnect', function () {
  console.log('disconnect')
  client.reconnect();
})
// Receive messages
client.on('message', function (topic, message) {
  // message is Buffer
  console.log('Received: ' + message.toString())
  
   $.pjax({url: pageUrl+ '?event=' + message, container: '#display'})
   
   //$.pjax.reload({container: '#display', async: false});
  //window.location.reload();
})
</script>
</body>

</html>