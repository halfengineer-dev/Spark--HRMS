<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\company\models\search\Company $searchModel
 */

?>
<?php Pjax::begin(['id'=>'company-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'company-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'logo_file',
                'format' => 'raw',
                'value' => function ($data) {
                    return Html::img($data->getImageUrl(true), [
                        'class' => 'img-responsive',
                        'alt' => $data,
                        'width' => '100',
                        'height' => '100'
                    ]);
                }
            ],
            'title',
            'legal_name',
            /* 'address',*/
             'country',
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'projectsCount',
                'value' => function ($data) {
                    return $data->getProjectsCount();
                },
                'visible' => User::isAdmin()
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'clientsCount',
                'value' => function ($data) {
                    return $data->getClientsCount();
                },
                'visible' => User::isAdmin()
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'financeBalance',
                'value' => function ($data) {
                    return $data->getFinanceBalance();
                },
                'visible' => User::isAdmin()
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
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => User::isAdmin() ? '{view} {update} {delete}' : '{view} {delete}'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
