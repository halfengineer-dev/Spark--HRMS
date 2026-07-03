<?php
use app\modules\company\models\Bank;
use app\modules\pms\models\Payment;
use yii\helpers\Html;
use app\modules\pms\models\Invoice;

/* @var $model app\modules\pms\models\Invoice */
/* @var $payment app\modules\pms\models\Payment */

$entity = ($model->company && $model->company->activeEntity) ? $model->company->activeEntity : '';
$client = $model->client;

?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Tax Invoice - <?= $model->code ?></title>
<style>
@import
	url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap')
	;

.items-table {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 30px;
	border: 1px solid #ddd;
}

.items-table td {
	padding: 15px;
	border: 1px solid #ddd;
	font-size: 14px;
	vertical-align: top;
	word-wrap: break-word;
	white-space: normal;
}

.items-table th, .address-table th, .invoice-details-table th {
	background: rgb(13, 110, 253);
	color: #fff;
	text-align: left;
	padding: 12px 15px;
	font-size: 13px;
	text-transform: uppercase;
	font-weight: bold;
	border: 1px solid rgb(13, 110, 253);
}

.items-table th.text-right {
	text-align: right;
}

.item-desc {
	font-weight: 600;
	margin-bottom: 8px;
}

.item-sub-desc {
	font-size: 12px;
	color: #666;
	white-space: normal;
}

.chunk-spacing {
	padding-top: 80px !important;
}

.invoice-container {
	max-width: 800px;
	margin: 0 auto;
	padding: 10px 40px 40px 40px;
	background: #fff;
}

.header {
	margin-bottom: 40px;
	border-bottom: 2px solid #f0f0f0;
	padding-bottom: 20px;
}

.header-left {
	width: 60%;
}

.header-right {
	width: 40%;
	text-align: right;
}

.tax-invoice-title {
	font-size: 32px;
	font-weight: 800;
	color: rgb(13, 110, 253);
	text-transform: uppercase;
	margin: 0;
	letter-spacing: 1px;
}

.logo {
	max-width: 160px;
	height: auto;
}

.address-table {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 30px;
	border: 1px solid #ddd;
}

.address-table td {
	padding: 15px;
	border: 1px solid #ddd;
	vertical-align: top;
	font-size: 13px;
	line-height: 1.6;
}

.address-name {
	font-size: 15px;
	font-weight: 700;
	color: rgb(13, 110, 253);
	margin-bottom: 6px;
	text-transform: uppercase;
}

.trn-label {
	font-size: 12px;
	font-weight: 500;
	color: #333;
	margin-top: 10px;
	border-top: 1px solid #eee;
	padding-top: 10px;
}

.invoice-details-table {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 30px;
	border: 1px solid #ddd;
}

.invoice-details-table td {
	padding: 10px 15px;
	font-size: 14px;
	border: 1px solid #ddd;
	color: #1a1a1a;
	font-weight: 600;
}

.totals-section {
	width: 100%;
	margin-top: 20px;
}

.totals-table {
	width: 320px;
	margin-left: auto;
	border-collapse: collapse;
}

.totals-table td {
	padding: 8px 15px;
	font-size: 14px;
	border: 1px solid #ddd;
}

.totals-label {
	color: #666;
	text-align: left;
}

.totals-value {
	text-align: right;
	font-weight: 600;
}

.payment-info {
	background: #fdfdfd;
	border: 1px solid #eee;
	padding: 15px;
	border-radius: 6px;
	margin-top: 20px;
}

.payment-title {
	font-size: 14px;
	font-weight: 700;
	color: rgb(13, 110, 253);
	margin-bottom: 10px;
	text-transform: uppercase;
}

.status-badge {
	display: inline-block;
	padding: 4px 12px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 700;
	text-transform: uppercase;
}

.status-paid {
	background: #e6f7ed;
	color: #0d8a43;
}

.status-pending {
	background: #fff4e6;
	color: #b45d00;
}
</style>
</head>

<body>

	<div class="invoice-container">
		<!-- Header -->
		<table width="100%" class="header" border="0" cellpadding="0"
			cellspacing="0">
			<tr>
				<td class="header-left">
					<h1 class="tax-invoice-title">Invoice</h1>
					<div style="margin-top: 15px;">
						<?php if (!empty($model->paid_on)) { ?>
							<span class="status-badge status-paid">Paid</span>
						<?php } else { ?>
							<span class="status-badge status-pending">Pending</span>
						<?php } ?>
					</div>
				</td>
				<td class="header-right"><img
					src="<?= $model->company->getImageUrl() ?>" class="logo" alt="logo"></td>
			</tr>
		</table>

		<!-- Addresses -->
		<table class="address-table">
			<thead>
				<tr>
					<th width="50%">BILL FROM</th>
					<th width="50%">BILL TO</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>
						<div class="address-name">
							<?php echo ($model->company && $model->company->legal_name) ? $model->company->legal_name : '' ?>
						</div>
						<div>
							<?php echo ($model->company && $model->company->address) ? $model->company->address : '' ?>
						</div>
						<?php if ($entity && !empty($entity->registration_no)) { ?>
							<div class="trn-label">
							<strong>Registration No./CIN:</strong> <?= $entity->registration_no ?>
							</div>
						<?php } else { ?>
							<div class="trn-label">
							<strong>Registration No./CIN:</strong> 
						</div>
						<?php } ?>
						<?php if ($entity && !empty($entity->gst)) { ?>
							<div class="trn-label">
							<strong>VAT/GST:</strong> <?= $entity->gst ?>
							</div>
						<?php } ?>
					</td>
					<td>
						<div class="address-name"><?= $client->company_name ?: $client->name ?></div>
						<div><?php echo($client->address); ?></div>
						<?php if ($client->phone) { ?>
							<div style="margin-top: 8px;">
							<strong>Tel:</strong> <?= $client->phone ?>
							</div>
						<?php } ?>
						<?php if ($client && !empty($client->registration_no)) { ?>
							<div class="trn-label">
							<strong>Registration No./CIN:</strong> <?= $client->registration_no ?>
							</div>
						<?php } ?>
						<?php if ($client && !empty($client->tax_no)) { ?>
							<div class="trn-label">
							<strong>VAT/GST:</strong> <?= $client->tax_no ?>
							</div>
						<?php } ?>
					</td>
				</tr>
			</tbody>
		</table>

		<!-- Invoice Details -->
		<table class="invoice-details-table">
			<thead>
				<tr>
					<th width="25%">Invoice no</th>
					<th width="25%">Date</th>
					<th width="25%">GST</th>
					<th width="25%">Payment Status</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?= $model->code ?></td>
					<td><?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium') ?></td>
					<td><?= $model->transaction ?: 'N/A' ?></td>
					<td>
						<?php if (!empty($model->paid_on)) { ?>
							Paid
						<?php } else { ?>
							Pending
						<?php } ?>
					</td>
				</tr>
			</tbody>
		</table>

		<!-- Items Table -->
		<table class="items-table">
			<thead>
				<tr>
					<th width="60%">Item & Description</th>
					<th class="text-right" width="20%">Amount</th>
					<th class="text-right" width="20%">Total</th>
				</tr>
			</thead>
			<tbody>
				<?php
    $description = $model->description;
    $chunks = preg_split('/(.{1,700})(\s|$)/s', $description, - 1, PREG_SPLIT_DELIM_CAPTURE);
    $chunks = array_filter($chunks);
    $first = true;
    ?>

				<?php foreach ($chunks as $index => $chunk) { ?>
					<tr>
					<td class="<?= !$first ? 'chunk-spacing' : '' ?>">

							<?php if ($first) { ?>
								<div class="item-desc"><?= $model->project ?></div>
							<?php } ?>

							<div class="item-sub-desc">
								<?= nl2br(trim($chunk)) ?>
							</div>
					</td>

					<td class="text-right">
							<?= $first ? $model->amountCurrency : '' ?>
						</td>

					<td class="text-right">
							<?= $first ? $model->amountCurrency : '' ?>
						</td>
				</tr>
					<?php

$first = false;
    }
    ?>
			</tbody>
		</table>

		<!-- Totals -->
		<div class="totals-section">
			<table class="totals-table">
				<tr>
					<td class="totals-label">Sub Total :</td>
					<td class="totals-value"><?php echo $model->amountCurrency ?></td>
				</tr>
				<?php if (isset($model->gst)) { ?>
					<tr>
					<td class="totals-label">GST(<?= $model->gst . '%' ?>) :</td>
					<td class="totals-value"><?php echo $model->getTaxAmount(); ?></td>
				</tr>
				<?php } ?>
				<tr>
					<td class="totals-label">Grand Total :</td>
					<td class="totals-value"><?php echo $model->getAmountWithTax(); ?></td>
				</tr>
				<tr>
					<td class="totals-label" style="padding-top: 15px;">
						<?php if ($model->state_id == Invoice::STATE_PAID) { ?>
							<b>Paid</b>
						<?php } else { ?>
							<b>Balance Due</b>
						<?php } ?>
					</td>
					<td class="totals-value"
						style="padding-top: 15px; font-size: 16px;"><b><?php echo $model->getAmountWithTax(); ?></b>
					</td>
				</tr>
			</table>
		</div>
		<pagebreak> <!-- Payment & Terms -->
		<div class="payment-info">
			<div class="payment-title">Terms and Conditions</div>
			<div style="font-size: 13px; color: #555;">
					<?php echo $payment->terms ?? '<ul><li>Invoice for IT services already provided hence refund is not possible.</li><li>All payments for software services are final and non-refundable.If you need to make any adjustments to your payment, please let us know within three (3) business days. We will process and settle the adjustment promptly.</li></ul>'; ?>
				</div>
		</div>
	
	</div>

	<?php if (isset($payment) && $payment && !empty($payment->transaction_type_id)) { ?>
		<pagebreak>
	<div class="invoice-container">
		<div class="header"
			style="border-bottom: 2px solid rgb(13, 110, 253);">
			<h1 class="tax-invoice-title" style="font-size: 24px;">Payment
				Instructions</h1>
		</div>

				<?php if ($model->withdrawals) { ?>
					<div class="payment-info" style="margin-bottom: 20px;">
			<div class="payment-title">Payment Link</div>
			<div style="padding: 10px;">
							<?php foreach ($model->pendingWithdrawals as $withdrawls) { ?>
								<p style="margin: 5px 0;">
									<?= Html::a($withdrawls->payment_link, $withdrawls->payment_link); ?>
								</p>
							<?php } ?>
						</div>
		</div>
				<?php } ?>

				<?php foreach ($payment->transaction_type_id as $key => $value) { ?>
					<div class="payment-info" style="margin-bottom: 20px;">
			<div class="payment-title">
							<?= ($key + 1) ?>. <?= $payment->getTransactionType($value) ?>
						</div>

						<?php if ($value == Payment::TYPE_ONLINE_UPWORK && $entity) { ?>
							<div style="text-align: center; padding: 20px;">
								<?php
            $link = $model->getAbsoluteUrl('pay');
            $link1 = $entity->website . '/paypal/transaction/add?a=' . $model->amount . '&c=' . $model->currency . '&d=' . $model . '';
            ?>
								<p>Scan to Pay</p>
				<barcode code="<?= $link1 ?>" size="1.2" type="QR" error="M" />
				<br> <br> <a href="<?= $link1 ?>"
					style="color: rgb(13, 110, 253); text-decoration: none; font-weight: 600;"><?= $link ?></a>
			</div>
						<?php } elseif ($value == Payment::TYPE_WIRETRANSFER || $value == Payment::TYPE_PAYPAL_PAYONEER) { ?>
							<div style="font-size: 14px; white-space: pre-wrap; color: #444;">
								<?php
            $banksQuery = $model->company->getBanks()->andWhere([
                'state_id' => Bank::STATE_ACTIVE,
                'type_id' => $model->currency_type_id
            ]);
            foreach ($banksQuery->each() as $bank) {
                echo $bank->getPaymentMethodData($bank, $value) . "\n\n";
            }
            ?>
							</div>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
		<?php } ?>





</body>

</html>