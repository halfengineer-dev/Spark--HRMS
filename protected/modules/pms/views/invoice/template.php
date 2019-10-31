<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>PromisOne Invoice</title>
<style>
body {
	font-family: "Open Sans", "arial";
	font-size: 20px;
	line-height: 23px;
}

.border tr td {
	border: 1px solid #eee;
}
</style>
</head>
<body bgcolor="#fff">

	<table style="margin: 0 auto;" width="900" cellspacing="0"
		cellpadding="0" border="0" bgcolor="">
		<tr>
			<td colspan="4"
				style="border-bottom: 1px solid #e6e6e6; text-align: center;">
				<h1>Invoice</h1>
			</td>
		</tr>
		<tr>
			<td height="45"></td>
		</tr>
		<tr>
<?php
$client = $model->client;
?>
						<!-- inner-table row start -->
			<td width="40%" colspan="3" style="text-align: left;">
				<div style="font-size: 20px;">
					<b><?= $client->name;?></b>
				</div>

							<?=$client->address?><br>
							Phone: <?=$client->phone?>
	
						</td>
			<td style="text-align: right;" width="60%">
						<?php echo Html::img( $pdf ? $model->project->company->getImagePath():$model->project->company->getImageUrl(true),['width'=>'150']);?>
						<div>
						
					<b><?php echo $model->project->company->legal_name?></b><br />
							<?php echo $model->project->company->address?></div>
			</td>
		</tr>
		<tr>
			<td height="45"></td>
		</tr>
		<tr>
			<!-- inner-table row start -->
			<td width="70%" colspan="2" style="text-align: left;"></td>
			<td style="text-align: right;" width="30%" colspan="2" id="no-border">
				<table border="1" width="80%" cellspacing="0" cellpadding="5">
					<tr style="text-align: center;">
						<th class="subheading centertxt" width="15%" style="white-space:nowrap;">Invoice no.</th>
						<th class="subheading centertxt" width="15%"  style="white-space:nowrap;">Date</th>
						<th class="subheading centertxt" width="15%" style="white-space:nowrap;">GST</th>
					</tr>
					<tr style="text-align: center;">
						<td class="centertxt"  style="white-space:nowrap;"><?= strtotime($model->created_on)?></td>
						<td class="centertxt"  style="white-space:nowrap;"><?= \Yii::$app->formatter->asDate($model->created_on, 'medium');?></td>
						<td class="centertxt"  style="white-space:nowrap;"><?= $model->gst?></td>
					</tr>

				</table> <!-- rightside table end-->
			</td>
		</tr>

		<tr>
			<td height="45"></td>
		</tr>

		<tr>
			<td colspan="4" style="vertical-align: top;">
				<table border="0" cellpadding="5px" cellspacing="0" width="100%"
					height="50%" class="border  table">
					<!-- description -->

					<tr bgcolor="#e8e3e3">

						<th style="text-align: left;" width="200px"><font color="#000">Project</font></th>
						<th style="text-align: center;" width="200px"><font color="#000">Description</font></th>
						<th style="text-align: right;" width="120px"
							style="text-align: right;"><font color="#000"
							style="text-align: right;">Amount</font></th>
					</tr>
					<tr class="">
						<td style="text-align: center; vertical-align: top; height: 400px;"><?= $model->getRelatedDataLink('project_id')?></td>
						<td style="text-align: center; vertical-align: top; height: 400px;"><?= $model->description?></td>
						<td style="text-align: right; vertical-align: top; height: 400px;" colspan="10"> <?= $model->amountCurrency?></td>
					</tr>

				</table>
				<table border="0" cellpadding="5px" cellspacing="0" width="100%"
					class="border">
					<tr>
						<th style="text-align: right;">Sub Total</th>

						<th style="text-align: right;">
										 <?= $model->amountCurrency?></th>
					</tr>
					<tr>
						<th style="text-align: right;">GST (<?= $model->gst . '%'?>)</th>
						<th style="text-align: right;"><?php      echo $model->getTaxAmount(); ?></th>

					</tr>
					<tr>
						<th style="text-align: right;">Total Due</th>
						<th style="text-align: right;">
									<?php      echo $model->getAmountWithTax(); ?></th>
					</tr>

				</table>

			</td>
		</tr>

		<tr>
			<td colspan="4"
				style="color: #ff1a1a; padding: 2px; text-align: center; border-top: 1px solid #e6e6e6;"
				width="100%" height="50px" align="center">
				<p  style="text-align: center;">
            					<?= $model->getStateBadge()?></p>
			</td>
		</tr>

		<tr style="text-align:center; clear: both; width: 100%;">
			<td colspan="4" style="border-top: 1px solid #e6e6e6; text-align:center;"><p
					style="margin-top: 40px;">This is a computer-generated document. No
					signature is required.</p></td>
		</tr>
	</table>

</body>
</html>