<?php
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>jiSchool Invoice</title>
<style>
body {
	font-family: "Open Sans", "arial";
	font-size: 15px;
	line-height: 23px;
}

.border tr td {
	border: 1px solid #eee;
}
</style>
</head>
<body bgcolor="#f0f0f0">
	<table style="margin: 0 auto;" width="900" cellspacing="0"
		cellpadding="0" border="0" bgcolor="">
		<tr>
			<td valign="top" align="center">
				<table border="0" width="100%" cellpadding="15" cellspacing="0"
					bgcolor="#fff">

					<tr align="center">
						<td colspan="4" style="border-bottom: 1px solid #e6e6e6;">
							<h1>Invoice</h1>
						</td>
					</tr>
					<tr>
						<td height="45"></td>
					</tr>
					<tr>
						<!-- inner-table row start -->
						<td width="40%" colspan="3" align="left">
							<p style="font-size: 20px;">
								<b><?= $model->getRelatedDataLink('client_id')?></b>
							</p>
							<?php
                             $client = $model->client;
                             ?>
							<?=$client->address?><br>
							Phone: <?=$client->phone?>
							
							<p></p>
						</td>
						<td align="right" width="60%">
							<p>ToXSL Technologies Pvt Ltd C-127, 4th floor, Phase 8,
								Industrial Area, Sector 72, Mohali, Punjab</p>
						</td>
					</tr>
					<tr>
						<td height="45"></td>
					</tr>
					<tr>
						<!-- inner-table row start -->
						<td width="70%" colspan="3" align="left"></td>
						<td align="right" width="30%" id="no-border">
							<table border="1" width="100%" cellspacing="0" cellpadding="5">
								<tr>
									<th>Invoice no.</th>
									<th>Date</th>
									<th>Gst No.</th>
								</tr>
								<tr>
									<td align="center"><?= strtotime($model->created_on)?></td>
									<td align="center"><?= \Yii::$app->formatter->asDate($model->created_on, 'medium');?></td>
									<td align="center"><?= $model->gst?></td>
								</tr>

							</table> <!-- rightside table end-->
						</td>
					</tr>
					<tr>
						<td height="45"></td>
					</tr>

					<tr>
						<td colspan="4" valign="top">
							<table border="0" cellpadding="5px" cellspacing="0" width="100%"
								height="50%" class="border  table">
								<!-- description -->

								<tr bgcolor="#e8e3e3">

									<th align="left" width="200px"><font color="#000">project_id</font></th>
									<th align="center" width="200px"><font color="#000">Description</font></th>
									<th align="right" width="120px" style="text-align: right;"><font
										color="#000" style="text-align: right;">Amount</font></th>
								</tr>
								<tr class="">
									<td align="center" style="vertical-align: top; height: 400px;"><?= $model->getRelatedDataLink('project_id')?></td>
									<td align="center" style="vertical-align: top; height: 400px;"><?= $model->description?></td>
									<td align="right" style="vertical-align: top; height: 400px;"
										colspan="10"><img
										src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSK6PpKuGnspvRUITfycH53UbyJI6YR3VmO-oN_kdw_cgjeIZsh"
										style="width: 10px; height: 15px;" /> <?= $model->amount?></td>
								</tr>

							</table>
							<table border="0" cellpadding="5px" cellspacing="0" width="100%"
								class="border">
								<tr>
									<th style="text-align: right;" align="right">Sub Total</th>

									<th style="text-align: right;" align="right"><img
										src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSK6PpKuGnspvRUITfycH53UbyJI6YR3VmO-oN_kdw_cgjeIZsh"
										style="width: 10px; height: 15px;" /> <?= $model->amount?></th>
								</tr>
								<tr>
									<th style="text-align: right;" align="right">GST</th>
									<th style="text-align: right;" align="right"><img
										src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSK6PpKuGnspvRUITfycH53UbyJI6YR3VmO-oN_kdw_cgjeIZsh"
										style="width: 10px; height: 15px;" /> <?= $model->gst?></th>
								</tr>

							</table>

						</td>
					</tr>

					<tr>
						<td colspan="4"
							style="color: #ff1a1a; padding: 2px; text-align: center; border-top: 1px solid #e6e6e6;"
							width="100%" height="50px" align="center">
							<p align="center">
            					<?= $model->getStateBadge()?></p>
						</td>
					</tr>

					<tr align="center" style="clear: both; width: 100%;">
						<td colspan="4" style="border-top: 1px solid #e6e6e6;"><p
								style="margin-top: 40px;">If you have any query regarding the
								invoice, please contact sales@jischoolerp.com</p></td>
					</tr>
				</table>
	
	</table>
</body>
</html>