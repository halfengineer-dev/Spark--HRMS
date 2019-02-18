<?php
use app\models\Interview;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$confirmLink = 'http://tms.jitalent.com:9090/interview/confirm/' . $model->id;
$rescheuleLink = 'http://tms.jitalent.com:9090/interview/schedule/' . $model->id;
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">Hi <?php echo  Html::encode($model->Project->full_name) ?>,</h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
			As per the telephonic conversation, I would like to invite you to attend an <?php echo $model->getType()?> interview on <b><?php  echo Html::encode(\Yii::$app->formatter->asDatetime($model->when))?></b>
			at our office in Mohali,Punjab.
		<?php if ($model->type_id==Interview::TYPE_FACE_TO_FACE){?>
		
		
		
		
		<p>
			The interview will last about 1 hour. <br> Interview Process:
		</p>
		<ul>
			<li>HR Round - one to one interview and document verification.</li>
			<li>Written Test - 20 minutes logical/aptitude objective test.</li>
			<li>Technical Round - One to one technical Interview</li>
			<li>Practical Test - Short practical assignment, If applicable.</li>
			<li>Final Round - Final discussion</li>
		</ul>
		<p>
			<br> Bring along your CV, 1 passport size photo, your original
			certificates and work experience letters.  <?php } ?><br> Kindly
			confirm your presence for this interview schedule by reverting to
			this email.

		</p>

		<p><?= Html::a('Yes, I will be on time.', $confirmLink) ?></p>
		<p><?= Html::a('No, Please reschedule', $rescheuleLink) ?></p>

		<p>
			If you have any question, please feel free to contact us at
			+91-9569127788 | 9569227788 or you can write us at: <br>
			<a href="mailto:hr@ozvid.com">hr@ozvid.com</a> | <a
				href="https://ozvid.com/">www.ozvid.com</a>.<br> Wishing you best of
			Luck!

		</p>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
