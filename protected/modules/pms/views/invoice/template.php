<?php
use yii\helpers\Html;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Absolute;
use yii\helpers\Url;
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
	border: 0.8px solid #777;
}

.pagebreak {
	clear: both;
	page-break-after: always;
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
					<p>Bill To:</p>
					<b><?= $client->name;?></b>
				</div> <b><?= $client->company_name;?></b><br>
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

			<td style="text-align: right;" colspan="4" id="no-border">
				<table class="border" width="50%" cellspacing="0" cellpadding="5">
					<tr style="text-align: center;">
						<th width="15%" style="white-space: nowrap;">Invoice no.</th>
						<th width="15%" style="white-space: nowrap;">Date</th>
						<?php if(isset( $model->gst)){?><th width="15%"
							style="white-space: nowrap;">GST</th><?php }?>
						<?php if(isset( $model->type)){?><th width="15%"
							style="white-space: nowrap;">Type</th><?php }?>
						<?php if(isset( $model->transaction)){?><th width="15%"
							style="white-space: nowrap;">Transaction Number</th><?php }?>
					</tr>
					<tr style="text-align: center;">
						<td style="white-space: nowrap; text-align: center;"><?= $model->code?></td>
						<td style="white-space: nowrap; text-align: center;"><?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium');?></td>
						<?php if(isset( $model->gst)){?><td
							style="white-space: nowrap; text-align: center;"><?= $model->gst?></td><?php }?>
						<?php if(isset( $model->type)){?><td
							style="white-space: nowrap; text-align: center;"><?= $model->getTransactionType()?></td><?php }?>
						<?php if(isset( $model->transaction)){?><td
							style="white-space: nowrap; text-align: center;"><?= $model->transaction?></td><?php }?>
						
					</tr>

				</table> <!-- rightside table end-->
			</td>
		</tr>

		<tr>
			<td height="45"></td>
		</tr>

		<tr>
			<td colspan="4" style="vertical-align: top;">
				<table cellpadding="5px" cellspacing="0" width="100%" height="50%"
					class="border">
					<!-- description -->

					<tr bgcolor="#e8e3e3">


						<th style="text-align: center;" width="400px">Description</th>
						<th style="text-align: center;" width="120px">Amount</th>
					</tr>
					<tr>

						<td
							style="text-align: center; vertical-align: top; height: 400px;"><b><?php echo $model->project  ?></b>
							<br><?php echo $model->description?></td>
						<td
							style="text-align: center; vertical-align: top; height: 120px;"> <?= $model->amountCurrency?></td>
					</tr>

					<tr>
						<td style="text-align: right;">Sub Total</td>

						<td style="text-align: center;">
										 <?= $model->amountCurrency?></td>
					</tr>
				<?php if(isset( $model->gst)){?>	<tr>
						<td style="text-align: right;">GST (<?= $model->gst . '%'?>)</td>
						<td style="text-align: center;"><?php      echo $model->getTaxAmount(); ?></td>

					</tr><?php }?>
					<tr>
						<td style="text-align: right;">Total Due</td>
						<td style="text-align: center;">
						<?php      echo $model->getAmountWithTax(); ?></td>
					</tr>

				</table>

			</td>
		</tr>

		<tr>
			<td colspan="4"
				style="color: #ff1a1a; padding: 2px; text-align: center; border-top: 1px solid #e6e6e6;"
				width="100%" height="50px" align="center">
				<p style="text-align: center;">
            					<?= $model->getStateBadge()?></p>
			</td>
		</tr>

		<tr style="text-align: center; clear: both; width: 100%;">
			<td colspan="4"
				style="border-top: 1px solid #e6e6e6; text-align: center;"><p
					style="margin-top: 40px;">This is a computer-generated document. No
					signature is required.</p></td>
		</tr>
	</table>
	<div class="pagebreak"></div>
	<b style="font-size:12px;">Payment Options</b>
	<br>	<br>
	<span style="font-size:12px;">1. Online/Paypal:</span>
	<p style="font-size: 14px">
		<a href="<?php echo $model->getAbsoluteUrl('payment') ?>"><?php echo $model->getAbsoluteUrl('payment') ?></a>
	</p>
	<span style="font-size:12px;">2. ACH: </span>
			 <?php
    \app\components\TDetailView::widget([
        'id' => 'bank-detail-view',
        'model' => $bank,
        'attributes' => [
            'debit_account_no',
            'swift_code',
            'ifsc_code',
            'bank_key',
            'bank_name',
            'address'
        ]
    ])?>
    <table>
		<tr>
			<td style="text-align:left;" colspan="4">
				<table class="border" width="650px" cellspacing="0" cellpadding="5">
					<tr>
						<th  style="font-size: 12px" cellspacing="0"
							cellpadding="5">Debit Acc. No.</th>
						<td width="70%" style="font-size: 12px" colspan="1"><?= $bank->debit_account_no  ?></td>
					</tr>
					<tr>
						<th style="font-size: 12px">Swift Code</th>
						<td style="font-size: 12px" colspan="1"><?= $bank->swift_code  ?></td>
					</tr>
					<tr>
						<th style="font-size: 12px">IFSC Code</th>
						<td style="font-size: 12px" colspan="1"><?= $bank->ifsc_code  ?></td>
					</tr>
					<tr>
						<th style="font-size: 12px">Bank Key</th>
						<td style="font-size: 12px" colspan="1"><?= $bank->bank_key  ?></td>
					</tr>
					<tr>
						<th style="font-size: 12px">Bank Name</th>
						<td style="font-size: 12px" colspan="1"><?= $bank->bank_name  ?></td>
					</tr>
					<tr>
						<th style="font-size: 12px">Bank Address</th>
						<td style="font-size: 12px" colspan="1"><?= $bank->address  ?></td>
					</tr>
				</table>
			</td>
		</tr>
	</table>

</body>
</html>