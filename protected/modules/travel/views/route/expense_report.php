<?php
use yii\helpers\Html;
$currencyTotals = [];
?>
<style>
body {
	font-family: 'Helvetica', sans-serif;
	color: #333;
	line-height: 1.4;
}

.header-table {
	width: 100%;
	border-bottom: 2px solid #444;
	margin-bottom: 20px;
	padding-bottom: 10px;
}

.table {
	width: 100%;
	border-collapse: collapse;
	margin-bottom: 20px;
}

.table th, .table td {
	border: 1px solid #ccc;
	padding: 8px;
	font-size: 11px;
}

.table th {
	background-color: #eee;
	font-weight: bold;
}

.text-right {
	text-align: right;
}

.section-title {
	background: #444;
	color: #fff;
	padding: 6px 10px;
	font-size: 12px;
	margin-top: 15px;
	font-weight: bold;
	text-transform: uppercase;
}

.grand-total {
	border: 2px solid #000;
	padding: 10px;
	margin-top: 20px;
	background: #f9f9f9;
	text-align: right;
	font-size: 16px;
}

.subtotal-row {
	background-color: #fafafa;
	font-weight: bold;
}
</style>

<table class="header-table">
	<tr>
		<td style="width: 50%;">
			<h2 style="margin: 0;">TRAVEL ROUTE EXPENSE REPORT</h2>
			<p>
				<strong>Travel Request:</strong> #<?= Html::encode($model->request) ?>
			</p>
		</td>
	</tr>
</table>

<div class="section-title">EMPLOYEE INFORMATION</div>

<table class="table">
	<tr>
		<th style="width: 25%;">Employee Name</th>
		<td style="width: 25%;"><?= Html::encode($model->request->employee->full_name ?? '-') ?></td>

		<th style="width: 25%;">Employee Code</th>
		<td style="width: 25%;"><?= Html::encode($model->request->employee->emp_code ?? '-') ?></td>
	</tr>

	<tr>
		<th>Designation</th>
		<td>
			<?= Html::encode($model->request->employee->designation->title ?? '-') ?>
		</td>

		<th>Company</th>
		<td>
			<?= $model->request->employee->company->title ?? '-' ?>
		</td>
	</tr>
	<tr>
		<th>Contact Number</th>
		<td><?= Html::encode($model->request->employee->contact_no ?? '-') ?></td>

		<th>Email</th>
		<td><?= Html::encode($model->request->employee->private_email ?? '-') ?></td>
	</tr>

	<tr>
		<th>Gender</th>
		<td><?= $model->request->employee->getGenderType() ?? '-' ?></td>
	</tr>
</table>

<div class="section-title">TRAVEL ROUTE</div>
<table class="table">
	<thead>
		<tr>
			<th>Title/Purpose</th>
			<th>Destination</th>
			<th>Departure</th>
			<th>Arrival</th>
			<th>Mode</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td><strong><?= $model->title ?></strong><br> <small><?= $model->purpose ?></small>
			</td>
			<td><?= $model->destination ?></td>
			<td><?= Yii::$app->formatter->asDatetime($model->departure_date, 'short') ?></td>
			<td><?= $model->arrival_date ? Yii::$app->formatter->asDatetime($model->arrival_date, 'short') : '-' ?></td>
			<td>
				<?= $model->getMode(); ?>
			</td>
		</tr>
		<?php if (!empty($model->conclusion)) { ?>
			<tr>
			<td colspan="5"
				style="background-color: #fdfdfd; font-style: italic;"><strong>Conclusion:</strong>
					<?= $model->conclusion ?>
				</td>
		</tr>
		<?php } ?>
	</tbody>
</table>

<?php if ($bookings) { ?>
<div class="section-title">1. TRANSPORTATION & BOOKINGS</div>
<table class="table">
	<thead>
		<tr>
			<th>Title</th>
			<th>Mode</th>
			<th>Route</th>
			<th>Charges</th>
			<th>Extra Charges</th>
			<th class="text-right">Total</th>
		</tr>
	</thead>
	<tbody>
			<?php
    $subtotalBookings = 0;
    foreach ($bookings as $b) {
        $amount = $b->getAmount();
        $subtotalBookings += $amount;
        $currencyName = $b->currency->name ?? 'USD';
        if (! isset($currencyTotals[$currencyName])) {
            $currencyTotals[$currencyName] = 0;
        }
        $currencyTotals[$currencyName] += $amount;
        ?>
				<tr>
			<td><?= Html::encode($b->title) ?> (<?= Html::encode($b->provider_name) ?>)</td>
			<td><?= $b->getMode() ?></td>
			<td><?= $b->route ?? '-' ?></td>
			<td><?= Yii::$app->formatter->asCurrency($b->charges, $b->currency->name) ?></td>
			<td><?= Yii::$app->formatter->asCurrency($b->extra_charges, $b->currency->name) ?></td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($amount, $b->currency->name) ?></td>
		</tr>
			<?php } ?>
		</tbody>
</table>
<?php } ?>

<?php if ($accommodations){ ?>
<div class="section-title">2. ACCOMMODATION</div>
<table class="table">
	<thead>
		<tr>
			<th>Hotel/Address</th>
			<th>Route</th>
			<th>Check In</th>
			<th>Check Out</th>
			<th>Charges</th>
			<th>Extra Charges</th>
			<th class="text-right">Total</th>
		</tr>
	</thead>
	<tbody>
			<?php
    $subtotalAcc = 0;
    foreach ($accommodations as $a) {
        $amount = $a->getAmount();
        $subtotalAcc += $amount;
        $currencyName = $a->currency->name ?? 'USD';
        if (! isset($currencyTotals[$currencyName])) {
            $currencyTotals[$currencyName] = 0;
        }
        $currencyTotals[$currencyName] += $amount;
        ?>
				<tr>
			<td><?= Html::encode($a->title) ?><br> <small><?= Html::encode($a->address) ?></small></td>
			<td><?= $a->route ?? '-' ?></td>
			<td><?= $a->check_in ?></td>
			<td><?= $a->check_out ?></td>
			<td><?= Yii::$app->formatter->asCurrency($a->charges, $a->currency->name) ?></td>
			<td><?= Yii::$app->formatter->asCurrency($a->extra_charges, $a->currency->name) ?></td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($amount, $a->currency->name) ?></td>
		</tr>
			<?php } ?>
			<tr class="subtotal-row">
			<td colspan="6" class="text-right">Accommodation Subtotal:</td>
			<td class="text-right">
					<?= Yii::$app->formatter->asCurrency($subtotalAcc, $accommodations[0]->currency->name) ?>
				</td>
		</tr>
	</tbody>
</table>
<?php } ?>

<?php if ($events){ ?>
<div class="section-title">3. EVENT DURING TRAVEL</div>
<table class="table">
	<thead>
		<tr>
			<th>Title</th>
			<th>Route</th>
			<th>Start Time</th>
			<th>End Time</th>
			<th>Charges</th>
			<th>Extra Charges</th>
			<th class="text-right">Total</th>
		</tr>
	</thead>
	<tbody>
			<?php
    $subtotalEvents = 0;
    foreach ($events as $ev) {
        $amount = $ev->getAmount();
        $subtotalEvents += $amount;
        $currencyName = $ev->currency->name ?? 'USD';
        if (! isset($currencyTotals[$currencyName])) {
            $currencyTotals[$currencyName] = 0;
        }
        $currencyTotals[$currencyName] += $amount;
        ?>
				<tr>
			<td><?= Html::encode($ev->title) ?></td>
			<td><?= $ev->route ?? '-' ?></td>
			<td><?= $ev->start_time ?></td>
			<td><?= $ev->end_time ?></td>
			<td><?= Yii::$app->formatter->asCurrency($ev->charges, $ev->currency->name) ?></td>
			<td><?= Yii::$app->formatter->asCurrency($ev->extra_charges, $ev->currency->name) ?></td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($amount, $ev->currency->name) ?></td>
		</tr>
			<?php } ?>
			<tr class="subtotal-row">
			<td colspan="6" class="text-right">Events Subtotal:</td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($subtotalEvents, $events[0]->currency->name) ?>
				</td>
		</tr>
	</tbody>
</table>
<?php } ?>

<?php if ($expenses){ ?>
<div class="section-title">4. MISCELLANEOUS & EXTRA EXPENSES</div>
<table class="table">
	<thead>
		<tr>
			<th>Title</th>
			<th>Mode</th>
			<th>Route</th>
			<th>Reason/Remarks</th>
			<th class="text-right">Amount</th>
		</tr>
	</thead>
	<tbody>
			<?php
    $subtotalMisc = 0;
    foreach ($expenses as $ex) {
        $amount = $ex->amount;
        $subtotalMisc += $amount;
        $currencyName = $ex->currency->name ?? 'USD';
        if (! isset($currencyTotals[$currencyName])) {
            $currencyTotals[$currencyName] = 0;
        }
        $currencyTotals[$currencyName] += $amount;
        ?>
				<tr>
			<td><?= Html::encode($ex->title) ?></td>
			<td><?= $ex->getMode() ?></td>
			<td><?= $ex->route ?? '-' ?></td>
			<td><?= Html::encode($ex->reason) ?></td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($ex->amount, $ex->currency->name) ?></td>
		</tr>
			<?php } ?>
			<tr class="subtotal-row">
			<td colspan="4" class="text-right">Misc Subtotal:</td>
			<td class="text-right"><?= Yii::$app->formatter->asCurrency($subtotalMisc, $expenses[0]->currency->name) ?>
				</td>
		</tr>
	</tbody>
</table>
<?php } ?>

<?php if (!empty($currencyTotals)){ ?>
<div class="section-title">EXPENSE SUMMARY BY CURRENCY</div>
<table class="table">
	<thead>
		<tr>
			<th>Currency</th>
			<th class="text-right">Total Amount</th>
		</tr>
	</thead>
	<tbody>
			<?php foreach ($currencyTotals as $currency => $total){ ?>
				<tr>
			<td><strong><?= Html::encode($currency) ?></strong></td>
			<td class="text-right"><strong><?= Yii::$app->formatter->asCurrency($total, $currency) ?></strong></td>
		</tr>
			<?php } ?>
		</tbody>
</table>
<?php } ?>

<div class="grand-total">
	<strong>GRAND TOTAL EXPENSES: </strong> <span
		style="font-size: 20px; color: #d9534f; margin-left: 10px;">
		<?= number_format($model->getTotalExpenses()) ?>
	</span>
</div>

<p style="font-size: 10px; color: #777; margin-top: 30px;">
	Report generated on: <?= date('Y-m-d H:i:s') ?>
</p>