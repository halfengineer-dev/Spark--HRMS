<?php
use yii\helpers\Url;

?>

<div class="row">
	<div class="col-md-6">
		<h4 class="text-center" align="center">
			<strong><u>Current Package</u></strong>
		</h4>
		<div class="card">
			<div class="card-body">
<?php
echo \app\components\TDetailView::widget([
    'id' => 'package-detail-view',
    'model' => $package,
    'options' => [
        'class' => 'table table-bordered'
    ],
    'attributes' => [
        [
            'attribute' => 'employee_id',
            'format' => 'raw',
            'value' => $package->getRelatedDataLink('employee_id')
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
        'employer_esi'
    ]
])?>
</div>
		</div>
	</div>
	<?php if(isset($revised_package)){?>
	<div class="col-md-6">
		<h4 class="text-center" align="center">
			<strong><u>Expected Package</u></strong>
		</h4>
		<div class="card">
			<div class="card-body">
<?php
echo \app\components\TDetailView::widget([
    'id' => 'package-detail-view',
    'model' => $revised_package,
    'options' => [
        'class' => 'table table-bordered'
    ],
    'attributes' => [
        [
            'attribute' => 'employee_id',
            'format' => 'raw',
            'value' => $revised_package->getRelatedDataLink('employee_id')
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
        'employer_esi'
    ]
])?>
</div>
		</div>
		
	</div>
	
</div>
<div class="card">
	<div class="card-body">
		<table width="100%" border="1" cellspacing="0" cellpadding="10"
					class="table-bordered" style="border-collapse: collapse;">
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
<div class="text-center mt-3">
			<a href="<?php echo Url::toRoute(['/employee/package/add','id' => $revised_package->employee_id,'goal_id'=>$goal->id,'amount' => $gross_amount])?>"
			class=" btn btn-success"> <i class="fa fa-plus append-icon"></i> Add Package
			</a>
		</div>
<?php }?>


