<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\ytd\models\Investment */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'YTD'),
    'url' => [
        '/ytd'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Investments'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="investment-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'investment-detail-view',
            'model' => $model,

            'attributes' => [
                'id',
                [
                    'attribute' => 'scheme_type_id',
                    'value' => $model->getSchemeType()
                ],
                'year',
                'total_house_rent',
                'landlord_name',
                'landlord_pan',
                'lta_total',
                'housing_loan_interest',
                'lic',
                'pf',
                'ppf',
                'vpf',
                'nsc',
                'ulip',
                'elss',
                'tution_fees',
                'housing_loan_repayment',
                'stamp_duty',
                'infrastructure_bonds',
                'bank_fixed_deposit',
                'post_office_deposit',
                'senior_citizen_savings',
                'sukanya_scheme',
                'others',
                'pension_funds',
                'central_gov_pension_scheme',
                'national_pension_scheme',
                'medical_individual',
                'medical_parents',
                'health_check_up',
                'interest_on_loan',
                'deduction_on_deposits',
                'other_deductions',
                'previous_income',
                'previous_pf',
                'previous_pt',
                'previous_tds',
                'income_from_other_source',
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id')
                ],
               /*  [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ], */
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions(),
            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="investment-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>