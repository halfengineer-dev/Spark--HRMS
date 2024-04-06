<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\attendance\models\Event;

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ProMIS.ONE</title>
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/css/welcome-page.css')?>">
</head>
<body>
	<div class="attendance-wrap">
		<div class="bg-white top_box">
			<div class="logo">
				<img src="<?=$this->theme->getUrl('img/toxsl_logo.png')?>"
					alt="logo">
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
  document.getElementById('clock').innerHTML =  h + ":" + m + ":" + s;
  setTimeout(startTime, 1000);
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
</body>
</html>