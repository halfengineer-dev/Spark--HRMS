<?php
use app\models\Interview;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$module = Yii::$app->getModule('massemailer');
$confirmLink = $module->emailImportHelper::getExtUrlBase() . 'candidate/confirm-interview/' . $model->id;
$rescheuleLink = $module->emailImportHelper::getExtUrlBase() . 'candidate/schedule/' . $model->id;
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">Hi <?php echo  Html::encode($model->Project->full_name) ?>,</h3></td>
</tr>

<tr>

	<td align="left">
		
			
		<?php if ($model->type_id==Interview::TYPE_FACE_TO_FACE){?>
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		As per the telephonic conversation, I would like to invite you to attend an <?php echo $model->getType()?> interview on <b><?php  echo Html::encode($model->formattedWhen)?>.</b>

			<br>You are requested to visit ToXSL office along with your updated
			CV.
		
		<p>
			Interview Duration: 30 - 45 mins. <br> Interview Process:
		</p>
		<ul>
			<li>HR Round</li>
			<li>Technical Round</li>
			<li>Practical Test - Short practical assignment, Only if applicable.</li>
			<li>Final Round</li>
		</ul>
		<p>Kindly confirm your presence for this interview schedule by
			reverting to this email.</p>
			<?php } ?>
			
			<?php if ($model->type_id==Interview::TYPE_TELEPHONIC){?>
			<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
			As per the telephonic conversation, I would like to inform you that your <?php echo $model->getType()?> interview has been schedule on <?php  echo Html::encode($model->formattedWhen)?>.
			
			</p> <b>Kindly confirm your availability by reverting to this email.</b>
			<?php }?>

		<p><?= Html::a('Yes, I will be on time.', $confirmLink) ?></p>
		<p><?= Html::a('No, Please reschedule', $rescheuleLink) ?></p>

		<p>
			If you have any query, feel free to contact us at +91-9569127788 |
			0172-4027788 or write at: <br> <a
				href="mailto:<?php echo $reply->emailAccount?>"><?php echo $reply->emailAccount?></a><br>
			
			<br> Wishing you best of Luck!


		</p>
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
			<b><i><?php echo isset($company)?$company->name:'ToXSL Technologies Pvt Ltd (ISO 9001:2015)';?><br> 
			<?php echo isset($company)?$company->contact:'09569227788';?> || <a
					href="mailto:<?php echo isset($company)?$company->email:'career@toxsl.com'?>"><?php echo isset($company)?$company->email:'career@toxsl.com'?></a>
					|| <a
					href="<?php echo isset($company)?$company->url:'https://toxsl.com/';?>"><?php echo isset($company)?$company->url:'https://toxsl.com/';?></a><br> <?php echo isset($company)?$company->address:'C-127, 4th Floor, Industrial Area, Phase-8 (Sec-72), Mohali (Chandigarh)';?><br>
					Software Services (Android, iOS, Web designing & Development)<br>
					Team Size: 125+ </i> </b>
		</p>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
