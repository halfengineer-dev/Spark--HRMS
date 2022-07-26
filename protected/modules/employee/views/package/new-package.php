<?php
use app\modules\employee\models\Package;
use app\models\User;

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
<?php if($revised_package->state_id == Package::STATE_APPROVED || User::isAdmin()){?>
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
				<strong><u>Current Package <?php if(User::isAdmin()){?>[Package Id : <?= $package->id?>][State : <?= $package->state?>]<?php }?></u></strong>
			</h4>
			<div class="card">
				<div class="card-body">
<?php
echo \app\components\TDetailView::widget([
    'id' => 'package-detail-view',
    'model' => $package,
    'attributes' => [
        [
            'attribute' => 'employee_id',
            'format' => 'raw',
            'value' => $package->getRelatedDataLink('employee_id')
        ],
        [
            'attribute' => 'designation_id',
            'format' => 'raw',
            'value' => $package->getDesignation()
        ],
        'basic',
        'pf',
        'hra',
        'esi',
        'others',
        'pt',
        'conveyance_allowance',
        'tds',
        'medical',
        [
            'attribute' => 'meal_benefits',
            'format' => 'raw',
            'value' => isset($package->meal_benefits) ? $package->meal_benefits : 0
        ],
        'loyalty_bonus',
        'gross',
        'insurance',
        'gratuity',
        'totalDeductions',
        'ctc',
        'in_hand',
        'employer_pf',
        'employer_esi',
        'effective_from_date',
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
				<strong><u>New Package<?php if(User::isAdmin() || $revised_package->state_id != Package::STATE_APPROVED){?> [Package Id : <?= $revised_package->id?>][State : <?= $revised_package->state?>]
			<?php }?></u></strong>
			</h4>
			<div class="card">
				<div class="card-body">
<?php
    echo \app\components\TDetailView::widget([
        'id' => 'package-detail-view',
        'model' => $revised_package,
        'attributes' => [
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $revised_package->getRelatedDataLink('employee_id')
            ],
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'value' => $revised_package->getDesignation()
            ],
            'basic',
            'pf',
            'hra',
            'esi',
            'others',
            'pt',
            'conveyance_allowance',
            'tds',
            'medical',
            [
                'attribute' => 'meal_benefits',
                'format' => 'raw',
                'value' => isset($revised_package->meal_benefits) ? $revised_package->meal_benefits : 0
            ],
            'loyalty_bonus',
            'gross',
            'insurance',
            'gratuity',
            'totalDeductions',
            'ctc',
            'in_hand',
            'employer_pf',
            'employer_esi',
            'effective_from_date',
            'lock_date',
            'created_on'
        ]
    ])?>
</div>
			</div>

		</div>

	</div>


	<div class="card">
		<div class="card-body">
			<table width="100%" border="1" cellspacing="0" cellpadding="10"
				class="table-bordered" style="border-collapse: collapse; font-size:14px">
				<tr>
					<td><b>Percentage increase in In-Hand </b></td>
					<td><?= $in_hand_percent?>%</td>
					<td><b> Percentage increase in CTC</b></td>
					<td><?= $ctc_percent?>%</td>
					<td><b> Percentage increase in Gross</b></td>
					<td><?= $gross_percent?>%</td>
				</tr>
			</table>
		</div>
	</div>
<?php }?>
</div>