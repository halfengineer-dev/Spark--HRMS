<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\company\models\search\Identity $searchModel
 */

?>
<?php
Pjax::begin([
    'id' => 'identity-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'identity-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'registration_no',
            'registration_date:date',
            'pan',
            'gst',
            /* 'pf_no',*/
            /* 'esi',*/
            /* 'domain',*/
            /* 'website',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            /* [
				'attribute' => 'company_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('company_id');  },
				],*/
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => User::isAdmin() ? '{view} {update} {delete}' : '{view} {delete}'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>