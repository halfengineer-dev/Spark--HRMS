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
	style="position: absolute; margin: 0px; right: 163px; top: 5px; font-size: 13px; font-weight: 600;">
	<?php echo $split_day[0];?>
 </div>
<div
	style="font-size: 13px; position: absolute; font-weight: 600; margin: 0px; right: 145px; top: 5px;">
	<?php echo $split_day[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 125px; font-size: 13px;">
	<?php echo $split_month[0];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 104px; font-size: 13px;">
	<?php echo $split_month[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 83px; font-size: 13px;">
	<?php echo $split_year[0];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 63px; font-size: 13px;">
	<?php echo $split_year[1];?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 43px; font-size: 13px;"> 	
 <?php echo $split_year[2];?> 
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 5px; right: 23px; font-size: 13px;"> 	
<?php echo $split_year[3];?>  
 </div>

<div
	style="position: absolute; font-weight: 600; margin: 0px; left: 64px; top: 46px; font-size: 13px;">
	<?php echo Html::encode($model->issued_to);?>
 </div>
<div
	style="position: absolute; font-weight: 600; margin: 0px; top: 84px; left: 130px; font-size: 13px;">
	<?php

echo ucwords($model->amountInWords);
?>
 </div>
<div class="myfixed1"
	style="position: absolute; font-weight: 600; overflow: visible; margin: 0px; right: 70px; top: 110px; font-size: 13px;">
	***<?php echo $model->amount."***"; ?>
 
</div>
