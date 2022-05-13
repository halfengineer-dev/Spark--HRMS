<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\ytd\models\Investment */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'YTD'),
    'url' => [
        '/employee'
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
		<div class="investment-view card-body">
			<h4 class="text-danger">Are you sure you want to delete this item?
				All related data is deleted</h4>
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

echo \app\components\TDetailView::widget([
            'id' => 'investment-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                [
                    'attribute' => 'scheme_type_id',
                    'value' => $model->getSchemeType()
                ],
                'total_house_rent',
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
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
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
         <?php  ?>
         <?php

$form = TActiveForm::begin([
            'id' => 'investment-form',
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
         echo $form->errorSummary($model);	
         ?>         <div class="col-md-12 text-right">
            <?= Html::submitButton('Confirm', ['id'=> 'investment-form-submit','class' =>'btn btn-success']) ?>
         </div>
         <?php TActiveForm::end(); ?>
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