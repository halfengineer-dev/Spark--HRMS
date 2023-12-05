<?php
use yii\bootstrap5\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Hello,</h3>
		<p style="text-align: left; margin-bottom: 8px;"><?php
   if (! empty($content)) {
    echo $content;
   }
   ?>
        </p>
        <p>
			<strong>Date :</strong> <?=  $model->day;?></p>
		<p>
			<strong>Start Time :</strong> <?=   Yii::$app->formatter->asDateTime($model->start_time);?></p>
		<p>
			<strong>End Time :</strong> <?=   Yii::$app->formatter->asDateTime($model->end_time);?></p>
		<p>
			<strong>Menu :</strong> <?=  $model->description;?></p>
        <p>
			<strong>  <?php echo \yii\helpers\Html::a('Check Cafeteria Availability',\Yii::$app->urlManager->createAbsoluteUrl([
                '/meal/default/machine',
                'id' => $model->id
            ]))?></strong>
		</p>
		
		 <p>
			<strong>  <?php echo \yii\helpers\Html::a('Give your valuable feedback',\Yii::$app->urlManager->createAbsoluteUrl([
                '/meal/feedback/feedback/'
            ]))?></strong>
		</p>
	</td>
</tr>
<!--body end-->