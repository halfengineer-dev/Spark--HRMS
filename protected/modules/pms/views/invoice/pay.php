<?php
use yii\helpers\Html;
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
	border: 1px solid #777;
}

.pagebreak {
	clear: both;
	page-break-after: always;
}
</style>
</head>
<body bgcolor="#fff">
	<div class="wrapper">
		<div class="card">
			<div class="card-body">
				<div class="col-md-12 text-center">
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
							Phone: <?=$client->phone?><br>
							
							<?php if(!empty($client->registration_no)){?>
							Registration No. : <?= $client->registration_no?><br>
							<?php }?>
							
							<?php if(!empty($client->tax_no)){?>
							Tax No. : <?= $client->tax_no?>
							<?php }?>
							
						</td>
							<td style="text-align: right;" width="60%">
						<?php echo Html::img( $model->project->company->getImageUrl(true),['width'=>'150']);?>
						<div>

									<b><?php echo $model->project->company->legal_name?></b><br />
							<?php echo $model->project->company->address?>
							</div>
							</td>
						</tr>
						<tr>
							<td height="45"></td>
						</tr>
						<tr>
							<!-- inner-table row start -->

							<td style="text-align: right;" colspan="4" id="no-border">
								<table class="border mx-auto" width="50%" cellspacing="0"
									cellpadding="5">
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
								<table cellpadding="5px" cellspacing="0" width="100%"
									height="50%" class="border">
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


					</table>
					<div class="mt-4">
						**Pay through <a
							href="<?= Url::toRoute(['payment','id' => $model->id])?>">Paypal</a>

					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>