<?php
use yii\helpers\Html;
use app\modules\finance\models\Cheque;
?>

<style>
@media print {
	body {
		margin: 0.8cm;
		font-weight: bold;
	}
}
</style>
<?php
$date = date('Y-m-d');
$arr = explode('-', $date);

$year = $arr[0];
$month = $arr[1];
$day = $arr[2];

$split_year = str_split($year, 1);
$split_month = str_split($month, 1);
$split_day = str_split($day, 1);

?>

<div
	style="position: absolute; margin: 0px; right: 165px; top: 30px; font-size: 13px; font-weight: 600;">
	<?php echo $split_day[0];?>
 </div>
<div
	style="font-size: 13px; position: absolute; font-weight: 600; margin: 0px; right: 147px; top:30px;">
	<?php echo $split_day[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 30px; right: 129px; font-size: 13px;">
	<?php echo $split_month[0];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top:30px; right: 111px; font-size: 13px;">
	<?php echo $split_month[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 30px; right: 93px; font-size: 13px;">
	<?php echo $split_year[0];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 30px; right: 75px; font-size: 13px;">
	<?php echo $split_year[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 30px; right: 57px; font-size: 13px;"> 	
 <?php echo $split_year[2];?> 
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 30px; right: 38px; font-size: 13px;"> 	
<?php echo $split_year[3];?>  
 </div>

<div
	style="position: absolute; font-weight: 600; margin: 0px; left: 130px; top: 75px; font-size: 13px;">
	<?php echo Html::encode($model->issued_to);?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 100px; left: 155px; font-size: 13px;">
	<?php

echo ucwords($model->amountInWords);
?>
 </div>
<div class="myfixed1"
	style="position: absolute; font-weight: 600; overflow: visible; margin: 0px; right: 70px; top: 135px; font-size: 13px;">
	***<?php echo $model->amount."***"; ?>
 
</div>
