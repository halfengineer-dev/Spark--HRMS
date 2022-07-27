<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Package $searchModel
 */

?>
<?php Pjax::begin(['id'=>'package-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'package-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => true,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'ctc',
            'basic',
            'in_hand',
            'hra',
            'others',
            'conveyance_allowance',
            'medical',
            'gross',
            'pf',
            'esi',
            'employer_pf',
            'employer_esi',
            'loyalty_bonus',
            'meal_benefits',
            'tds',
            'insurance',
            'pt',
            'gratuity',
            'effective_from_date',
            'next_review_date',
            'lock_date',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getDesignationOptions() : null,
                'value' => function ($data) {
                    return $data->getDesignation();
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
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
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>