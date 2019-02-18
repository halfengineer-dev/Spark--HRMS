<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			Dear <b><?php echo  Html::encode($model->Project->full_name) ?></b>,
		</h3></td>
</tr>
<br>

<tr>

	<td align="left">
		<p>
			<br>Greeting from ToXSL !!!
		</p>
		<p>Thank you very much for taking the time to interview with us. We appreciate your interest in the company and the job.
		</p>
		<p>I am sorry to inform you that you have not been selected for the position.
		</p>
		<p>Best wishes for a successful job search. Thank you, again, for your interest in our company.
		</p>
		
	</td>
</tr>
<tr>
	<td align="left" style="padding-top: 8px; padding-bottom: 3px;">
		<p
			style="font-size: 14px; border-top: 1px solid #ececec; padding: 16px 0px 4px; text-align: left; color: #666; margin-top: 10px;"></p>
		<p
			style="font-size: 14px; padding: 0 0px 20px; text-align: left; color: #666">
			Thanks & Regards,<b><br>HR
				Team <br>ToXSL Technologies Pvt. Ltd<br> C-127, 4th Floor,
				Industrial Area,<br> Phase-8, Mohali, Punjab.<br> 0172-4027788 |
				+91-9569127788</b>
		</p>
	</td>
</tr>
</tbody>

<tfoot>
	<tr>
		<td
			style="border-radius: 4px; border-top-left-radius: 0px; border-top-right-radius: 0px; height: 25px; font-family: Lato, sans-serif; border-top: 1px solid #ebebeb; border-bottom: 0;"
			align="left" bgcolor="#00A65A"><h3
				style="font-size: 15px; font-weight: 400; color: #fff; margin: 0;">Copyright
									&copy; <?php echo \yii::$app->name?></h3></td>
	</tr>
</tfoot>
</table>
</table>
</body>
</html>
