<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\ytd\models\search\Investment $searchModel
 */

?>

<?php Pjax::begin(['id'=>'investment-pjax-grid']); ?>
    <?php

echo TGridView::widget([
        'id' => 'investment-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'year',
            [
                'attribute' => 'scheme_type_id',
                'filter' => isset($searchModel) ? $searchModel->getSchemeTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getSchemeType();
                }
            ],
            /* 'total_house_rent',*/
            /* 'lta_total',*/
            /* 'housing_loan_interest',*/
            /* 'lic',*/
            /* 'pf',*/
            /* 'ppf',*/
            /* 'vpf',*/
            /* 'nsc',*/
            /* 'ulip',*/
            /* 'elss',*/
            /* 'tution_fees',*/
            /* 'housing_loan_repayment',*/
            /* 'stamp_duty',*/
            /* 'infrastructure_bonds',*/
            /* 'bank_fixed_deposit',*/
            /* 'post_office_deposit',*/
            /* 'senior_citizen_savings',*/
            /* 'sukanya_scheme',*/
            /* 'others',*/
            /* 'pension_funds',*/
            /* 'central_gov_pension_scheme',*/
            /* 'national_pension_scheme',*/
            /* 'medical_individual',*/
            /* 'medical_parents',*/
            /* 'health_check_up',*/
            /* 'interest_on_loan',*/
            /* 'deduction_on_deposits',*/
            /* 'other_deductions',*/
            /* 'previous_income',*/
            /* 'previous_pf',*/
            /* 'previous_pt',*/
            /* 'previous_tds',*/
            /* 'income_from_other_source',*/
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
          /*   [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ], */
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>