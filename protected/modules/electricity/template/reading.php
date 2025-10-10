<?php
/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Reading */
/* @var $totalConsumption float */
/* @var $dailyLimit float */
/* @var $readingLink string */
use yii\helpers\Html;
use yii\helpers\Url;

?>

<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Daily Consumption Alert</h3>

		<p>
			Total consumption for today: <strong><?= $model->value ?> units</strong><br>
			Your daily limit is: <strong><?= $limit ?> units</strong><br>
		</p>

		<p>Please investigate the cause of over-usage.</p>

		<p>
			<strong>Link:</strong> :- <?=Html::a('View Reading Detail', Url::toRoute(['/electricity/reading/view/', 'id' => $model->id], true));?>
        </p>
	</td>
</tr>
