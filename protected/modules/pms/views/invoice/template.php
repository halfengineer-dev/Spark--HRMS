<?php
use app\modules\company\models\Bank;
use yii\helpers\Html;

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<!--[if !mso]><!-->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!--<![endif]-->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title></title>
<link
	href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&amp;family=Roboto:wght@100;300;400;500;700;900&amp;family=Sacramento&amp;display=swap"
	rel="stylesheet">
<link rel="stylesheet"
	href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
	integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA=="
	crossorigin="anonymous" referrerpolicy="no-referrer" />
<style type="text/css">
/* Basics */
body {
	Margin: 0;
	padding: 0;
	min-width: 100%;
	font-family: 'Roboto', sans-serif;
}

table {
	border-spacing: 0;
	font-family: 'Roboto', sans-serif;
	color: #222;
}

td {
	padding: 2px;
}

img {
	border: 0;
}

.wrapper {
	width: 100%;
	table-layout: fixed;
	-webkit-text-size-adjust: 100%;
	-ms-text-size-adjust: 100%;
}

.webkit {
	max-width: 900px;
	background-color: #FFFFFF;
	margin: 0px 0px 20px;
}

.outer {
	Margin: 0 auto;
	width: 100%;
	max-width: 900px;
}

.top-table h1 {
	font-size: 47px;
	font-weight: 400;
	margin: 0;
}

.templet-head th, .desciption-table td {
	border-bottom: 1px solid #e9ecef;
	border-left: 1px solid #e9ecef;
}

.trans-table td {
	border-bottom: 1px solid #e9ecef;
	padding: 10px;
}

.top-table p {
	margin: 0;
	padding: 2px 0px;
	color: #111;
	font-size: 15px;
}

.billed-table p {
	margin: 0;
	padding: 2px 0px;
	color: #111;
	font-size: 15px;
}

.desciption-table thead tr th {
	color: #fff;
	text-align: left;
	padding: 17px 9px;
}

.desciption-table tbody tr td {
	color: #111;
	text-align: left;
	padding: 10px 20px;
	border-bottom: 1px solid #dad6d6;
	font-size: 14px;
}

.outer h2 {
	color: #444;
	margin-bottom: 8px;
	font-weight: 500;
	margin-top: 30px;
	border-bottom: 1px solid #e2e1e3;
	max-width: 78%;
	padding-bottom: 27px;
}

.top-table {
	position: relative;
}

.top-table img {
	position: absolute;
	top: -1px;
	left: 40px;
}

.payment-table td {
	border: 0.8px solid #777;
	margin: 10px;
}

.pagebreak {
	clear: both;
	page-break-after: always;
}

@media ( max-width :767px) {
}

@media ( max-width :576px) {
}
</style>

</head>
<body>
	<center class="wrapper">
		<div class="webkit">
			<table class="outer" align="center">
				<tbody>
					<tr>
						<td align="center"
							style="background-image: url(<?= $this->theme->getUrl('img/pdf-img/my.svg')?>); background-repeat: no-repeat; height: 53px;"
							class="templet-head">
							<table style="width: 100%;" class="top-table">
								<tbody>
									<tr>
										<td align="center" class="logo-td " style="padding-top: 20px;">
									<?php echo Html::img( $pdf ? $model->company->getImagePath():$model->company->getImageUrl(true),['width'=>'100']);?></td>
										<td align="right" style="width: 73%;">
											<table cellspacing="0" cellpadding="0"
												style="width: 100%, height:100%;">
												<tr>
													<td
														style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
														<img
														src="<?= $this->theme->getUrl('img/pdf-img/phone-call.svg')?>"
														width="15px" style="padding-right: 5px;"><?= !empty($model->company->contact->mobile_no)?$model->company->contact->mobile_no:'+919569127788'?>
													</td>
													<td
														style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
														<img
														src="<?= $this->theme->getUrl('img/pdf-img/phone-call.svg')?>"
														width="15px" style="padding-right: 5px;"><?= !empty($model->company->contact->landline_no)?$model->company->contact->landline_no:'+918047190082'?>
													</td>
													<?php if(isset( $model->company->contact->email)){?><td
														style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
														<img
														src="<?= $this->theme->getUrl('img/pdf-img/email.svg')?> "
														width="15px" style="padding-right: 5px;"><?= $model->company->contact->email?>
													</td>
													<?php }?>
													<?php if(isset( $model->company->entity->website)){?><td
														style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
														<img
														src="<?= $this->theme->getUrl('img/pdf-img/web.svg')?> "
														width="15px" style="padding-right: 5px;"><?= $model->company->entity->website?>
													</td><?php }?>
												</tr>
											</table>

										</td>
									</tr>
								</tbody>
							</table>
						</td>
					</tr>
					<tr>
						<td align="center"
							style="padding-bottom: 17px; padding-top: 27px; border-bottom: 1px solid #e2e1e3; width: 78%; color: #444;">
							<h2 style="font-weight: 500;">INVOICE</h2>
						</td>
					</tr>
					<tr>
						<td
							style="background-color: #fff; padding: 10px 20px; padding-top: 25px;"
							class="templet-head">
							<table style="width: 100%;" class="billed-table">
								<tbody>
									<tr>
                                <?php
                                $client = $model->client;
                                ?>
                                        <td align="left">

											<p
												style="color: #0083eb; margin-bottom: 8px; font-weight: 800; font-size: 14px;">INVOICE
												TO</p>

											<p><?= $client->name;?></p>
											<p><?= $client->company_name;?></p>
											<p><?=$client->address?></p>
											<p>Phone: <?=$client->phone?></p>
											<?php if(!empty($client->registration_no)){?>
							Registration No./CIN : <?= $client->registration_no?><br>
							<?php }?>
							
							<?php if(!empty($client->tax_no)){?>
							Tax No./GST : <?= $client->tax_no?>
							<?php }?>
										</td>

										<td align="right" style="vertical-align: top;">

											<p
												style="color: #0083eb; margin-bottom: 8px; font-weight: 500; font-size: 14px;">PAY
												TO</p>
											<p><?php echo $model->company->legal_name?></p>
											<p><?php echo $model->company->address?></p>
											<p><?php if(!empty($model->company->entity->registration_no)){?>
							Registration No./CIN : <?= $model->company->entity->registration_no?><br>
							<?php }?></p>
							<p><?php if(!empty($model->company->entity->registration_no)){?>
							Tax No./GST : <?= $model->company->entity->gst?><br>
							<?php }?></p>

										</td>

									</tr>

								</tbody>
							</table>
						</td>
					</tr>
					<tr>
						<td style="background-color: #fff; padding: 0px 20px;"
							class="templet-head">
							<table style="width: 100%;" class="trans-table">
								<tbody>

									<tr>

										<td align="left"
											style="border-top: 1px solid #e9ecef; border-left: 1px solid #e9ecef; padding: 17px; border-right: 1px solid #e9ecef; vertical-align: top; width: 25%;">
											<p style="color: #0083eb; font-weight: 500; font-size: 14px;">
												INVOICE NO</p>
											<p style="font-size: 15px;"><?= $model->code?></p>


										</td>

										<?php if(isset( $model->transaction)){?><td align="left"
											style="border-right: 1px solid #e9ecef; border-top: 1px solid #e9ecef; padding: 17px; border-right: 1px solid #e9ecef; vertical-align: top; width: 25%;">
											<p
												style="color: #0083eb; margin-bottom: 8px; font-weight: 500; font-size: 14px; margin-bottom: -5px;">
												TRANSACTION NO</p>
											<p style="font-size: 15px"><?= $model->transaction?></p>
										</td><?php }?>
										<?php if(isset( $model->gst)){?><td align="left"
											style="padding: 17px; padding-top: 20px; border-top: 1px solid #e9ecef; border-right: 1px solid #e9ecef; vertical-align: top; width: 25%;">
											<p
												style="color: #0083eb; font-weight: 500; font-size: 14px; margin-bottom: -5px;">
												GST</p>
											<p style="font-size: 15px"><?= $model->gst?></p>
										</td><?php }?>
										<td align="left"
											style="padding: 17px; padding-top: 20px; border-top: 1px solid #e9ecef; border-right: 1px solid #e9ecef; vertical-align: top; width: 25%;">
											<p
												style="color: #0083eb; font-weight: 500; font-size: 14px; margin-bottom: -5px;">
												DATE</p>
											<p style="font-size: 15px"><?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium');?></p>
										</td>

										<?php if(isset( $model->type)){?><td align="left"
											style="border-right: 1px solid #e9ecef; padding: 17px;; border-top: 1px solid #e9ecef; vertical-align: top; width: 25%;">
											<p
												style="color: #0083eb; margin-bottom: 8px; font-weight: 500; font-size: 14px; margin-bottom: -5px;">
												PAYMENT METHOD</p>
											<p style="font-size: 15px"><?= $model->getTransactionType()?></p>
										</td><?php }?>

									</tr>

								</tbody>
							</table>
						</td>
					</tr>
					<tr>
						<td style="background-color: #fff; padding: 37px 20px;"
							class="templet-head">
							<table style="width: 100%;" class="desciption-table">
								<thead
									style="background-image: linear-gradient(to bottom, #5bb1ef, #0083eb);">
									<tr>
										<th
											style="text-align: left; padding: 10px 20px; font-size: 15px; font-weight: 500; background-image: linear-gradient(to bottom, #5bb1ef, #0083eb);">
											DESCRIPTION</th>
										<th
											style="text-align: right; padding: 10px 20px; font-size: 15px; text-align: center; font-weight: 500; background-image: linear-gradient(to bottom, #5bb1ef, #0083eb);">
											AMOUNT</th>

									</tr>
								</thead>
								<tbody>
									<tr>
										<td><?php echo $model->project?>
											<p
												style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 14px; text-align: left;">
												<?php echo $model->description?></p></td>

										<td
											style="text-align: center; border-right: 1px solid #e9ecef;"><?= $model->amountCurrency?></td>
									</tr>
									<tr>
										<td colspan="" style="text-align: right;">SubTotal</td>
										<td
											style="text-align: center; border-right: 1px solid #e9ecef;"><?= $model->amountCurrency?></td>
									</tr>
									<?php if(isset( $model->gst)){?><tr>
										<td colspan="" style="text-align: right;">GST (<?= $model->gst . '%'?>)</td>
										<td
											style="text-align: center; border-right: 1px solid #e9ecef;"><?php echo $model->getTaxAmount(); ?></td>
									</tr><?php }?>
									</tr>
									<tr>
										<td colspan="" style="text-align: right; padding: 10px 20px;">Grand
											Total</td>
										<td
											style="text-align: center; border-right: 1px solid #e9ecef;"><?php   echo $model->getAmountWithTax(); ?></td>
									</tr>
								</tbody>
							</table>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<sethtmlpagefooter name="myFooter2" value="on" />
		<htmlpagefooter name="myFooter2">
		<table width="100%">
			<tr>
				<td style="background-color: #f7f7f7; padding: 37px 100px;"
					class="templet-head">
					<table style="width: 100%;" class="billed-table">
						<tbody>
							<tr>

								<td align="left" style="width: 50%;">
									<p style="color: #0083eb; font-weight: 500;">PAYMENT INFO</p>
									<p>Paypal: paypal.me/toxsl</p>
									<p>Account Holder name: <?php echo $model->company->legal_name?></p>

								</td>

								<td align="left"
									style="width: 50%; vertical-align: top; padding-left: 50px;">
									<p style="color: #0083eb; font-weight: 500;">TERMS AND
										CONDITIONS</p>
									<p>Once order done, money can't refund. Delivery might delay
										due to some external</p>


								</td>

							</tr>

						</tbody>
					</table>
				</td>
			</tr>
		</table>
		</htmlpagefooter>

		<div class="pagebreak"></div>
		<center class="wrapper">
			<div class="webkit">
				<table style="margin: 0 auto;" width="900" cellspacing="0"
					cellpadding="0" border="0" bgcolor="" class=" outer" align="center">
					<tbody>
						<tr>
							<td align="center"
							style="background-image: url(<?= $this->theme->getUrl('img/pdf-img/my.svg')?>); background-repeat: no-repeat; height: 53px;"
							class="templet-head">
								<table style="width: 100%;" class="top-table">
									<tbody>
										<tr>
											<td align="center" class="logo-td "
												style="padding-top: 20px;">
									<?php echo Html::img( $pdf ? $model->company->getImagePath():$model->company->getImageUrl(true),['width'=>'100']);?></td>
											<td align="right" style="width: 73%;">
												<table cellspacing="0" cellpadding="0"
													style="width: 100%, height:100%;">
													<tr>
														<td
															style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
															<img
															src="<?= $this->theme->getUrl('img/pdf-img/phone-call.svg')?>"
															width="15px" style="padding-right: 5px;"><?= !empty($model->company->contact->mobile_no)?$model->company->contact->mobile_no:'+919569127788'?>
													</td>
														<td
															style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
															<img
															src="<?= $this->theme->getUrl('img/pdf-img/phone-call.svg')?>"
															width="15px" style="padding-right: 5px;"><?= !empty($model->company->contact->landline_no)?$model->company->contact->landline_no:'+918047190082'?>
													</td>
													<?php if(isset( $model->company->contact->email)){?><td
															style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
															<img
															src="<?= $this->theme->getUrl('img/pdf-img/email.svg')?> "
															width="15px" style="padding-right: 5px;"><?= $model->company->contact->email?>
													</td>
													<?php }?>
													<?php if(isset( $model->company->entity->website)){?><td
															style="color: #fff; list-style: none; font-size: 12px; padding-right: 15px;">
															<img
															src="<?= $this->theme->getUrl('img/pdf-img/web.svg')?> "
															width="15px" style="padding-right: 5px;"><?= $model->company->entity->website?>
													</td><?php }?>
												</tr>
												</table>

											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>


						<tr>
							<td style="background-color: #fff; padding: 37px 20px;"
								class="templet-head">
								<table style="width: 100%;" class="desciption-table">
									<thead
										style="background-image: linear-gradient(to bottom, #5bb1ef, #0083eb);">
										<tr>
											<th
												style="text-align: left; padding: 10px 20px; font-size: 15px; font-weight: 500; background-image: linear-gradient(to bottom, #5bb1ef, #0083eb);">
												Payment Options</th>


										</tr>

									</thead>
									<tbody>
										<tr>
											<td>1. Online/Paypal:
												<p
													style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 14px; text-align: left;">
											<?php echo Html::a($model->getExtUrl($model->getUrl('pay')),$model->getExtUrl($model->getUrl('pay'))) ?></p>
											</td>



										</tr>

										<tr>
											<td>2. ACH:

												<p>
			 <?php
    $banksQuery = $model->company->getBanks()->andWhere([
        'state_id' => Bank::STATE_ACTIVE
    ]);

    foreach ($banksQuery->each() as $bank) {
        echo \app\components\TDetailView::widget([
            'id' => 'bank-detail-view',
            'model' => $bank,
            'attributes' => [
                'debit_account_no',
                'swift_code',
                'ifsc_code',
                'bank_name',
                'address'
            ]
        ]);
    }
    ?></p>
											</td>
										</tr>

										<tr>
											<td>3. SWIFT:</td>
											<p
												style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 14px; text-align: left;">
											<?php
        $banksQuery = $model->company->getBanks()->andWhere([
            'state_id' => Bank::STATE_ACTIVE
        ]);

        foreach ($banksQuery->each() as $bank) {
            echo \app\components\TDetailView::widget([
                'id' => 'bank-detail-view',
                'model' => $bank,
                'attributes' => [
                    'debit_account_no',
                    'swift_code',
                    'ifsc_code',
                    'bank_name',
                    'address'
                ]
            ]);
        }
        ?></p>
										</tr>

									</tbody>
								</table>
							</td>
						</tr>
					</tbody>

				</table>
		
		</center>

</body>
</html>
