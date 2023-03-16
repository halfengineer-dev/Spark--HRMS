<?php
use app\modules\ytd\models\Tax;
use app\modules\ytd\models\Setting;

?>
<div class="wrapper">
	<div class="card">
		<div class="tax-view">
         <?php echo  \app\components\PageHeader::widget(['title' => 'Tax Calculations']); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">

<?php
$setting = Setting::findActive()->one();
$amount = 0;
$paid_hra = 0;
$basic10 = 0;
$hra_deduction = 0;
if ($investment && ($investment->total_house_rent != 0)) {
    $hra = $package->hra * 12;
    $basic40 = ($package->basic * 12) * 0.4;
    $paid_hra = $investment->total_house_rent;
    $basic10 = ($package->basic * 12) * 0.1;
    $amount = $paid_hra - $basic10;
    $amount = $paid_hra - $basic10;
    if ($amount < 0) {
        $amount = 0;
    }
    if ($hra <= $basic40 && $hra <= $amount) {
        $hra_deduction = $hra;
    } else if ($basic40 <= $hra && $basic40 <= $amount) {
        $hra_deduction = $basic40;
    } else {
        $hra_deduction = $amount;
    }
}

if ($investment == null) {
    $investment_deductions = 0;
} else {
    // deductions added by employee in investment
    $investment_deductions = $investment->getOtherDeductionsSum();
}

// deductions of PF,PT and Insurance from employee Package
$deductions = ($package) ? ($package->pt * 12) : 0;
$deductions += ($package) ? ($package->pf * 12) : 0;
$deductions += ($package) ? ($package->insurance * 12) : 0;
$other_deductions = $deductions + $investment_deductions;
$standard_deduction = ($setting) ? $setting->std_deduction : 50000;
$total_package_salary = Tax::getTotalIncome($package->id);
$total_inv_salary = 0;
if ($investment) {
    $total_inv_salary = $investment->getOtherIncomes();
}
$total_salary = $total_inv_salary + $total_package_salary;
$taxable_income = round($total_salary - ($hra_deduction + $other_deductions + $standard_deduction));
$tax_amount = 0;
$taxable_amount = 0;
if ($taxable_income > 500000) {
    $taxable_amount = round(Tax::getTaxAmount($taxable_income)['total_tax']);
}
$tax_amount_ses = round(((($setting) ? ($setting->ses_charge / 100) : 0.04) * $taxable_amount) + $taxable_amount);
$prev_tds = 0;
if ($investment) {
    $prev_tds = $investment->previous_tds;
    $tax_amount = $tax_amount_ses - $prev_tds;
} else {
    $tax_amount = $tax_amount_ses;
}
?>
<div class="row">
				<div class="col-md-4">
					<h5>1. HRA Deductions</h5>
					<p>
Rent Paid = <?=$paid_hra ?><br>
<?php if($paid_hra != 0){?>
HR Allowance = <?=$hra ?> <br>
40% Basic = (<?=$package->basic?> * 12) * 0.4 =  <?=$basic40 ?><br>
10% Basic = (<?=$package->basic?> * 12) * 0.1 =<?=$basic10 ?><br>
Rent Paid - 10% Basic = <?=$amount ?><br>
Smallest among HRA, 40% Basic, Rent Paid - 10% Basic = <?= $hra_deduction?><br><?php }?>
HRA Deduction = <?= $hra_deduction?> 
		</p>
				</div>
				<div class="col-md-4">
					<h5>2. Other deductions</h5>
					<p>
						<b>Deduction from Package:</b> <br>
		Professional Tax (PT) = <?=($package->pt * 12)?><br>
		Provident Fund (PF) = <?=($package->pf * 12)?><br>
		Insurance = <?=($package->insurance * 12)?><br>
		Package Deduction Total: <?=$deductions?><br> <br> <b>Investment
							Deductions:</b> <br>
		Investment Deduction Total: <?= $investment_deductions?> <br>
		Deduction Total: <?= $other_deductions?> <br>
					</p>
				</div>
				<div class="col-md-4">
					<h5>3. Standard deduction</h5>
					<p> Standard Deduction = <?= $standard_deduction?></p>
				</div>
				<hr>
				<br> <br> <br>

				<div class="col-md-4">
					<h5>4. Total income</h5>
					<p>
		Package Income: <?= $total_package_salary?> <br>
		Other Income: <?= $total_inv_salary?> <br>
		Total Income: <?= $total_salary?> <br>
					</p>
				</div>
				<div class="col-md-4">
					<h5>5. Calculate taxable amount</h5>
					<p>
						Total Income - (HRA Deduction + Deduction Total + Standard
						Deduction) <br>
		<?= $total_salary ?> - (<?= $hra_deduction?> + <?= $other_deductions?> + <?= $standard_deduction?>)<br>
		Taxable Amount = <?= $taxable_income?>
		</p>
				</div>
				<div class="col-md-4">
					<h5>6. Tax Amount</h5>
					<p> 
		Taxable Amount = <?= $taxable_income?>  </p>
		<?php $min_rebate = ($setting) ? ($setting->min_rebate) : 500000;?>
		<p> Minimum Rebate Amount = <?= $min_rebate?>/-  </p>
		<?php if($taxable_income < $min_rebate){?>
		<p>As Taxable income is less than Min. Rebate amount,So calculated Tax
						will be 0/-</p>
		<?php }else{?>
		<?php $tax_data = Tax::getTaxAmount($taxable_income);?>
					<table class="table-bordered table-sm text-center" width="80%">
						<tr class="table-primary">
							<th>Income</th>
							<th>Tax %</th>
							<th>Tax Amount</th>
						</tr>
						<tr class="table-secondary">
							<td>0 - 2.5 Lakh</td>
							<?php $tax = ($setting) ? ($setting->level_one_rate) : 0?> 
							<td><?=$tax?>%</td>
							<td><?= isset($tax_data['first']) ? $tax_data['first'] : 0?>/-</td>
						</tr>
						<tr class="table-secondary">
							<td>2.5 - 5 Lakh</td>
							<?php $tax = ($setting) ? ($setting->level_two_rate) : 5?> 
							<td><?=$tax?>%</td>
							<td><?= isset($tax_data['second']) ? $tax_data['second'] : 0?>/-</td>
						</tr>
						<tr class="table-secondary">
							<td>5 - 10 Lakh</td>
							<?php $tax = ($setting) ? ($setting->level_three_rate) : 20?> 
							<td><?=$tax?>%</td>
							<td><?= isset($tax_data['third']) ? $tax_data['third'] : 0?>/-</td>
						</tr>
						<tr class="table-secondary">
							<td>Above 10 Lakh</td>
							<?php $tax = ($setting) ? ($setting->level_four_rate) : 30;?>
							<td><?= $tax?>%</td>
							<td><?= isset($tax_data['fourth']) ? $tax_data['fourth'] : 0?>/-</td>
						</tr>
						<tr class="table-success">
							<th>Total</th>
							<td></td>
							<th><?= $taxable_amount?>/-</th>
						</tr>
					</table>
					<?php }?>
					<p> Tax Amount = <?=$taxable_amount?>/-
		</p>
				</div>
				<br> <br> <br>
				<div class="col-md-4">
					<h5>7. Adding SES charge</h5>
					<p>
						SES Charge = 4% of Tax Amount <br>
		(<?=$taxable_amount?> * 0.4) + <?= $taxable_amount?><br>
		Total Tax Amount = <?= $tax_amount_ses?>
		</p>
				</div>
				<div class="col-md-4">
					<h5>8. Deducting previous TDS (if any)</h5>
					<p>
		Previous TDS = <?= $prev_tds?><br>
		Total Gross Tax Amount  = <?= $tax_amount_ses?> - <?= $prev_tds?><br>
	    Net Tax Amount  = <?= $tax_amount?>
		</p>
				</div>
			</div>
		</div>
	</div>
</div>