<!DOCTYPE html>
<html lang="en">
<head>
<style>
body {
	font-family: "Lato", sans-serif;
}

p {
	line-height: 25px;
	margin: 0;
}

.border-radius {
	border-radius: 4px;
}
</style>
</head>
<body>
	<table border="0" width="100%" cellpadding="0" cellspacing="0">
		<tr>
			<td align="center" valign="top">
				<table class="border-radius" width="630px" cellpadding="15"
					cellspacing="0" style="border: 1px solid #eee;">
					<thead>
						<tr>
							<th align="left" bgcolor="#00A65A"
								style="border-bottom-left-radius: 0 !important; border-bottom-right-radius: 0 !important; border-radius: 4px; padding: 5px 13px 3px;"><h3
									style="font-size: 16px; font-weight: 400; color: #fff;"><?php echo \yii::$app->name?></h3></th>
						</tr>
					</thead>
					<tbody>
						<h4 class="text-center" align="center" style="margin: 5px">
							<strong><u>Today's Interview List</u></strong>
						</h4>
						<table width="100%" style="border: 1px solid #999"
							cellpadding="20px" cellspacing="0" class="table-bordered">
							<tr style="border: 1px solid #999">
								<th style="border: 1px solid #999" width="10%"><b> ID </b></th>
								<th style="border: 1px solid #999" width="15%"><b> Name </b></th>
								<th style="border: 1px solid #999" width="15%"><b> Type </b></th>
								<th style="border: 1px solid #999" width="15%"><b> State </b></th>
								<th style="border: 1px solid #999" width="15%"><b> When </b></th>

							</tr>
					<?php foreach ($model as $interview) {?>
					<tr style="border: 1px solid #999" height="40px">
								<td style="border: 1px solid #999" width="10%"><?php echo $interview->id; ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $interview->linkify(); ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $interview->type; ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $interview->state; ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $interview->when; ?></td>

							</tr>
					<?php }?>

				</table>
						<br>
						<h4 class="text-center" align="center" style="margin: 5px">
							<strong><u>Today's Joining List</u></strong>
						</h4>
						<table width="100%" style="border: 1px solid #999"
							cellpadding="20px" cellspacing="0" class="table-bordered">
							<tr style="border: 1px solid #999">
								<th style="border: 1px solid #999" width="10%"><b> ID </b></th>
								<th style="border: 1px solid #999" width="15%"><b> Name </b></th>
								<th style="border: 1px solid #999" width="15%"><b> Designation </b></th>
								<th style="border: 1px solid #999" width="15%"><b> State </b></th>
								<th style="border: 1px solid #999" width="15%"><b> Salary </b></th>

							</tr>
					<?php foreach ($offers as $offer){?>
					<tr style="border: 1px solid #999" height="40px">
								<td style="border: 1px solid #999" width="10%"><?php echo $offer->id; ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $offer->linkify(); ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $offer->designation; ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $offer->state;  ?></td>
								<td style="border: 1px solid #999" width="15%"><?php echo $offer->salary; ?></td>

							</tr>
					<?php }?>

				</table>

						<tr>
							<td align="left" style="padding-top: 8px; padding-bottom: 3px;">
								<p
									style="font-size: 14px; border-top: 1px solid #ececec; padding: 16px 0px 4px; text-align: left; color: #666; margin-top: 10px;"></p>
								<p
									style="font-size: 14px; padding: 0 0px 20px; text-align: left; color: #666">
									Thanks & Regards,<br><?php echo \yii::$app->name?> Team.</p>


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
			</td>
		</tr>
	</table>
</body>
</html>
