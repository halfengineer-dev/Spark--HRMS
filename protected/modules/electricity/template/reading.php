  <?php

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<tr>
	<td align="left" style="padding: 20px 40px;">
		<h3
			style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;">
			Daily Consumption Alert</span>,
		</h3>

		<p>
			Total consumption for today: <strong><?=$totalConsumption?> units</strong><br>
			Your daily limit is: <strong><?=$dailyLimit?> units</strong><br>
		</p>
		<p>Please investigate the cause of over-usage.</p>
	</td>
</tr>
