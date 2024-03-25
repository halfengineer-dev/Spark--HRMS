<?php
use yii\helpers\Html;
use app\modules\pms\models\Invoice;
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

.border tr td, th {
	border: 1px solid #777;
}
</style>
</head>
<body bgcolor="#fff">

	<table style="margin: 0 auto;" width="900" cellspacing="0"
		cellpadding="0" border="0" bgcolor="">
		<tr>
			<td colspan="4"
				style="border-bottom: 1px solid #e6e6e6; text-align: center;">
				<h1>Project Payment Report</h1>
			</td>
		</tr>
		<tr>
			<td height="45"></td>
		</tr>
		<tr>
        <?php
        $client = $project->client;
        ?>
						<!-- inner-table row start -->
			<td width="40%" colspan="3" style="text-align: left;">
				<div>
					<p>Bill To:</p>
					<b><?= $client->name;?></b>
				</div> <b><?= $client->company_name;?></b><br>
							<?=$client->address?><br>
							Phone: <?=$client->phone?>
	
						</td>
			<td style="text-align: right;" width="60%">
						<?php echo Html::img( $pdf ? $project->company->getImagePath():$project->company->getImageUrl(true),['width'=>'150']);?>
						<div>

					<b><?php echo $project->company->legal_name?></b><br />
							<?php echo $project->company->address?></div>
			</td>
		</tr>
		<tr>
			<td height="45"></td>
		</tr>
		<tr>
			<!-- inner-table row start -->

			<td style="text-align: center;" colspan="4" id="no-border"><b><?php echo $project?></b>
			</td>
		</tr>

		<tr>
			<td height="45"></td>
		</tr>

		<tr>
			<td colspan="4" style="vertical-align: top;">
				<table cellpadding="5px" cellspacing="0" width="100%" height="50%"
					class="border">
					<tr bgcolor="#e8e3e3">
						<th style="text-align: center;" width="100px">ID</th>
						<th style="text-align: center;" width="400px">Description</th>
						<th style="text-align: center;" width="120px">Amount</th>
						<th style="text-align: center;" width="120px">Invoice On</th>
						<th style="text-align: center;" width="120px">Paid On</th>
					</tr>
					<!-- description -->
<?php
    $total = 0;
    foreach ($project->invoices as $model) {

            $currency = $model->currency;
            if ($model->state_id == Invoice::STATE_PAID) {
                $total += $model->amount;
            }
            ?>
					<tr style="text-align: left;backgroud-color:<?php echo $model->state_id == Invoice::STATE_PAID ?'grey': 'white'?>">
						<td style="text-align: center; vertical-align: center;"><br><?php echo $model->id?></td>
						<td style="text-align: left; vertical-align: center;"><br><?php echo $model->description?></td>

						<td style="text-align: center; vertical-align: center; height:"> <?= $model->getAmountCurrency() ?></td>
						<td style="text-align: center; vertical-align: center; height:"> <?= Yii::$app->formatter->asDate($model->invoiced_on)?></td>
						<td style="text-align: center; vertical-align: center; height:"> <?= Yii::$app->formatter->asDate($model->paid_on)?></td>
					</tr>
<?php }?>


					<tr>
						<td></td>
						<td style="text-align: right;">Total Paid</td>

						<td style="text-align: center;"><b><?= $currency->symbol ?> <?= $total?></b></td>
						<td></td>
						<td></td>
					</tr>

					<tr>
						<td></td>
						<td style="text-align: right;">Total Due</td>
						<td style="text-align: center;">
						<?= $currency->symbol ?> <?php      echo $project->getPendingInvoices(); ?></td>
						<td></td>
						<td></td>
					</tr>

				</table>

			</td>
		</tr>


	</table>

</body>
</html>