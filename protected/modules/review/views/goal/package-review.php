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
        'meal_benefits',
        'loyalty_bonus',
        'gross',
        'insurance',
        'gratuity',
        'totalDeductions',
        'ctc',
        'in_hand',
        'employer_pf',
        'employer_esi',
        'next_review_date'
    ]
])?>
</div>
		</div>
	</div>
	<?php if(isset($revised)){?>
	<div class="col-md-6">
		<h4 class="text-center" align="center">
			<strong><u>New Package</u></strong>
		</h4>
		<div class="card">
			<div class="card-body">
<?php
    echo \app\components\TDetailView::widget([
        'id' => 'package-detail-view',
        'model' => $revised,
        'attributes' => [
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $revised->getRelatedDataLink('employee_id')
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
                'value' => isset($revised->meal_benefits) ? $revised->meal_benefits : 0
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
            'next_review_date'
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
			
			<?php

    $in_hand_percent = round(($revised->in_hand - $package->in_hand) / $package->in_hand * 100);
    $ctc_percent = round(($revised->ctc - $package->ctc) / $package->ctc * 100);
    $gross_percent = round(($revised->gross - $package->gross) / $package->gross * 100);

    ?>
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
	<a
		href="<?php echo $goal->getUrl('complete',['id'=>$goal->id,'gross'=> $revised->gross,'designation_id'=>$package->designation_id])?>"
		class=" btn btn-success"> <i class="fa fa-plus append-icon"></i>
		Confirm Package
	</a>
</div>
<?php }?>


