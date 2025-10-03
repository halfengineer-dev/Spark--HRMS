<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
use app\modules\employee\models\Vehicle;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Vehicle $searchModel
 */

?>

<?php Pjax::begin(['id'=>'vehicle-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'vehicle-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => true,
        'exportColumns' => Vehicle::getExportColumns(),
        'columns' => [
            'id',
            'title',
            'vehicle_no',
            [
                'attribute' => 'company_id',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getCompany();
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                },
                'visible' => User::hasDepartment('HR')
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'parking_slot_id',
                'filter' => isset($searchModel) ? $searchModel->getParkingSlotOptions() : null,
                'value' => function ($data) {
                    return $data->getParkingSlotType();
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
                'attribute' => 'is_lock',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getLockOptions() : null,
                'value' => function ($data) {
                    if ($data->is_lock) {
                        return '<i class="fa fa-unlock text-success" title="Unlocked"></i>';
                    } else {
                        return '<i class="fa fa-lock text-danger" title="Locked"></i>';
                    }
                }
            ],
                
            /* [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ], */
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'visible' => User::hasDepartment('HR')
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>