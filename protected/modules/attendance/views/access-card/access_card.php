<?php
use yii\helpers\Html;

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
<?php $contact = ($model->company  && $model->company->contact) ? $model->company->contact : ''?>
	<table style="margin: auto; text-align: center">
		<tr>

			<td style="width: 220px;">
				<table
					style="border-collapse: collapse; border: 1px solid #4a4a4a; margin: auto"
					cellpadding="5">

					<tr>
						<td colspan="2"
							style="padding: 0; background: #0083eb; height: 30px;"></td>
					</tr>
					<tr>
						<td style="text-align: center" colspan="2"><img
							style="width: 100px; margin: auto;"
							src="<?php echo Yii::$app->view->theme->getUrl('img/toxsl_logo.png')?>">
						</td>
					</tr>
					<tr>
						<td style="padding: 5px; text-align: center;" colspan="2">
						<?php 
					echo Html::img($model->user->getImageUrl(), [
					    'class' => 'img-fluid',
					    'alt' => $model->user,
					    'width' => '12%'
					]);
					?>

						</td>
					</tr>
					<tr>
						<td style="text-align: right">Name:</td>
						<td style="text-align: left"> <?php echo $access_card->user;?> </td>
					</tr>
					<tr>
						<td style="text-align: right">Id:</td>
						<td style="text-align: left"><?php echo $access_card->user_id;?></td>
					</tr>
					<tr>
						<td colspan="2"
							style="text-align: center; font-size: 14px; padding-bottom: 0"><h5>Toxsl
								Technologies Pvt. Ltd.</h5></td>
					</tr>
					<tr>
						<td colspan="2" style="text-align: center; font-size: 12px;">C-127,
							Phase 8, Industrial Area, Sector 72, Mohali, Punjab <br>
							Contact No.: <?= $contact ? $contact->landline_no : ''?> , <?= $contact ? $contact->mobile_no : ''?>
							</td>
					</tr>
					<tr>
						<td colspan="2"
							style="padding: 0; background-color: rgb(240, 27, 27); height: 30px;">
						</td>
					</tr>

				</table>
			</td>
		</tr>

	</table>

	<br>
	<br>
	<br>

</body>
</html>