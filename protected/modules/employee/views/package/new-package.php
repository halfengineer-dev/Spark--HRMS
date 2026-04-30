<?php
use app\modules\employee\models\Package;
use app\models\User;
use app\modules\payroll\models\SettingsForm;

?>
<?php
$this->registerCss("
   .accept {
              border: 1px solid #1fae66;
              padding: 6px 15px;
              background: #1fae66;
              color: white;
              font-size: 13px;
              font-weight: bold;
              margin-right: 5px;
              border-radius: 5px;
            }
         .reject {
              border: 1px solid #dc3545;
              padding: 6px 15px;
              background: #dc3545;
              color: white;
              font-size: 13px;
              font-weight: bold;
              margin-right: 5px;
              border-radius: 5px;
            }
        .approve {
              border: 1px solid #f79b2c;
              padding: 6px 15px;
              background: #f79b2c;
              color: white;
              font-size: 13px;
              font-weight: bold;
              margin-right: 5px;
              border-radius: 5px;
            }
            a:hover{
                color: #000;
             }
");
?>
<div class="wrapper">
	<div class="row">
		<div class="col-md-12">
<?php if($revised_package->state_id == Package::STATE_APPROVED ){?>
	<div class="card">
				<div class="card-body text-center">
				<?php echo $revised_package->getActions()?>
			</div>
			</div>
		</div>
<?php }?>


</div>
	<div class="row">
		<div class="col-md-6">
			<h4 class="text-center" align="center">
				<strong><u>Current Package </u></strong>
			</h4>
			<div class="card">
				<div class="card-body">
<?php
echo \app\components\TDetailView::widget([
    'id' => 'package-detail-view',
    'model' => $package,
    'attributes' => [
        'id',
        [
            'attribute' => 'state_id',
            'format' => 'raw',
            'value' => ($package) ? $package->getStateBadge() : ''
        ],
        [
            'attribute' => 'employee_id',
            'format' => 'raw',
            'value' => ($package) ? $package->getRelatedDataLink('employee_id') : ''
        ],
        [
            'attribute' => 'designation_id',
            'format' => 'raw',
            'value' => ($package) ? $package->getDesignation() : ''
        ],
        'basic',

        'hra',

        'others',
        'pt',
        'conveyance_allowance',
        'tds',
        'medical',

        [
            'attribute' => 'meal_benefits',
            'format' => 'raw',
            'value' => isset($package->meal_benefits) ? $package->meal_benefits : 0,
            'visible' => (new SettingsForm())->enable_meal
        ],
        'loyalty_bonus',
        'insurance',
        'gratuity',
        'gross',
        'ctc',
        'inHand',
        'pf',
        'employer_pf',
        'esi',
        'employer_esi',
        'totalDeductions',
        'effective_from_date',
        'next_review_date',
        'lock_date',
        'created_on'
    ]
])?>
</div>
			</div>
		</div>
	<?php if(isset($revised_package)){?>
	<div class="col-md-6">
			<h4 class="text-center" align="center">
				<strong><u>New Package</u></strong>
			</h4>
			<div class="card">
				<div class="card-body">
<?php
    echo \app\components\TDetailView::widget([
        'id' => 'package-detail-view',
        'model' => $revised_package,
        'attributes' => [
            'id',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => ($revised_package) ? $revised_package->getStateBadge() : ''
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => ($revised_package) ? $revised_package->getRelatedDataLink('employee_id') : ''
            ],
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'value' => ($revised_package) ? $revised_package->getDesignation() : ''
            ],
            'basic',
            'hra',

            'others',
            'pt',
            'conveyance_allowance',
            'tds',
            'medical',
            [
                'attribute' => 'meal_benefits',
                'format' => 'raw',
                'value' => isset($revised_package->meal_benefits) ? $revised_package->meal_benefits : 0,
                'visible' => (new SettingsForm())->enable_meal
            ],
            'loyalty_bonus',

            'insurance',
            'gratuity',
            'gross',
            'ctc',
            'inHand',
            'pf',
            'employer_pf',
            'esi',
            'employer_esi',
            'totalDeductions',

            'effective_from_date',
            'next_review_date',
            'lock_date',
            'created_on'
        ]
    ])?>
</div>
			</div>

		</div>

	</div>

<?php

    $in_hand_percent = 0;
    $ctc_percent = 0;
    $gross_percent = 0;
    if ($revised_package && $package) {

        $in_hand_percent = round(($revised_package->in_hand - $package->in_hand) / $package->in_hand * 100);
        $ctc_percent = round(($revised_package->ctc - $package->ctc) / $package->ctc * 100);
        $gross_percent = round(($revised_package->gross - $package->gross) / $package->gross * 100);
    }
    ?>
	<div class="card">
		<div class="card-body">
			<table width="100%" border="1" cellspacing="0" cellpadding="10"
				class="table-bordered"
				style="border-collapse: collapse; font-size: 16px">
				<tr>
					<td><b>Increase in In-Hand </b></td>
					<td><?= $in_hand_percent?>%</td>
					<td><b>Increase in CTC</b></td>
					<td><?= $ctc_percent?>%</td>
					<td><b>Increase in Gross</b></td>
					<td><?= $gross_percent?>%</td>
				</tr>
			</table>
		</div>
	</div>
<?php }?>
</div>