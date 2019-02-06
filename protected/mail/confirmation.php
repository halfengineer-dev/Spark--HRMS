<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$module = Yii::$app->getModule('massemailer');
$confirmLink = $module->emailImportHelper::getExtUrlBase() . 'candidate/confirm-offer/' . $model->id;
$rescheuleLink = $module->emailImportHelper::getExtUrlBase() . 'candidate/reject-offer/' . $model->id;
$pdf = $module->emailImportHelper::getExtUrlBase() . 'candidate/export-pdf/' . $model->id;
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			Dear <b><?php echo  Html::encode($model->resume->full_name) ?></b>,
		</h3></td>
</tr>
<br>

<tr>

	<td align="left">
		<p>
			<br>Congratulation!
		</p>
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
			ToXSL is pleased to offer you position of <b><?php echo $model->designation?></b>.
			Your expected date of joining will be <b><?php echo $model->joining_date ?></b>
			at <b>09:30 am</b>.<br> <br> You are requested to bring the following
			documents in original, along with the one copies of each.
		</p>

		<p>Certificates supporting educational qualifications along with mark
			sheets
		
		<ul>
			<li>X th Certificate & mark sheets.</li>
			<li>XII th Certificate & mark sheets.</li>
			<li>Degree Certificate & Semester/year-wise Mark sheets.</li>
			<li>Master's Certificate & Semester/year-wise Mark sheets.</li>
			<li>Diploma/PG Diploma Certificate & Transcripts.</li>
			<li>Any other Certificates with supporting documents - if any.</li>
			<li>Salary Slip / Salary Certificate of last 3 months, if applicable.</li>
			<li>Offer letter, appointment letter, increment letter/s from last
				employer, if applicable.</li>
			<li>Relieving letter / Experience letter from last employer, if
				applicable.</li>
			<li>4 passport size latest colored photograph.</li>
			<li>One copy of profile / resume / CV.</li>
			<li>2 identity proofs – one personal with photo on it & one address
				proof [Passport, Aadhar card, pan Card, driving incense etc.]</li>
			<li>Pan card - If Pan Card not Available please provide- Proof of
				application of Pan Card along with the copy of Passport.</li>
			<li>Medical Certificate issued by any MBBS doctor that employee is
				medically fit for sitting job.</li>
			<li>Kindly bring your original documents with you which will be
				returned after verification.</li>
		</ul>
		<p>*This offer is made on the basis of information provided by you
			during interview process. Any information found false or fabricated
			on verification will lead to withdrawal of offer.</p>
		<p>
			<br> Kindly confirm by reverting to this email.
		</p>

		<p><?= Html::a('Yes', $confirmLink) ?></p>
		<p><?= Html::a('No', $rescheuleLink) ?></p>
		<p><?= Html::a('Download Offer Letter', $pdf) ?></p>

		<p>
			If you have any question, please feel free to contact us at
			+91-9569127788 or you can write us at: <br> <a
				href="mailto:<?php echo $reply->emailAccount?>"><?php echo $reply->emailAccount?></a>

		</p>
		<p>We look forward to welcoming you to the ToXSL team.</p>
	</td>
</tr>
<tr>
	<td align="left" style="padding-top: 8px; padding-bottom: 3px;">
		<p
			style="font-size: 14px; border-top: 1px solid #ececec; padding: 16px 0px 4px; text-align: left; color: #666; margin-top: 10px;"></p>
		<p
			style="font-size: 14px; padding: 0 0px 20px; text-align: left; color: #666">
			Thanks & Regards,<b><br><?php echo \yii::$app->user->identity->full_name?><br>HR
				Executive <br>ToXSL Technologies Pvt. Ltd<br> C-127, 4th Floor,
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
