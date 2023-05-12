<?php
use yii\helpers\Html;

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
	<table width="225px"
		style="border-collapse: collapse; border: 1px solid #4a4a4a; margin: auto"
		cellpadding="5">
		<tr>
			<td style="text-align: center" colspan="2"><img
				style="width: 100px; margin: auto;"
				src="<?php echo Yii::$app->view->theme->getUrl('img/toxsl_logo.png')?>">
			</td>
		</tr>
		<tr>
			<td style="padding: 5px; text-align: center" colspan="2"><?php echo $model->user->getProfileImagePath()?><img
				style="width: 100px; height: 100px; border: 1px solid #4a4a4a; margin: auto;"
				src="<?php

    echo Html::img($model->user->getProfileImagePath(), [
        'class' => 'img-fluid',
        'alt' => $model->user,
        'width' => '100%'
    ]);

    ?>
				
               "></td>
		</tr>
		<tr>
			<td style="text-align: right">Name:</td>
			<td> <?php echo $model->full_name;?> </td>
		</tr>
		<tr>
			<td style="text-align: right">Id:</td>
			<td><?php echo $model->id;?></td>
		</tr>
		<tr>
			<td colspan="2" style="text-align: center; font-size: 14px;"><h5>Toxsl
					Technologies Pvt. Ltd.</h5></td>
		</tr>
		<tr>
			<td colspan="2"
				style="text-align: center; background-color: #0083eb; color: #fff; font-size: 14px;">C-127,
				Phase 8, Industrial Area, Sector 72, Mohali, Punjab</td>
		</tr>

	</table>
</body>
</html>