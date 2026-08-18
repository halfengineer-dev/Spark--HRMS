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
 * @var app\modules\employee\models\search\Template $searchModel
 * @var int $id
 */

?>
<?php Pjax::begin(['id' => 'template-pjax-grid', 'enablePushState' => false, 'enableReplaceState' => false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'template-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width:80px;']
            ],
            'title',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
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
                'header' => Yii::t('app', 'Actions'),
                'template' => '{select}',
                'buttons' => [
                    'select' => function ($url, $model) use ($id) {
                        $url = Url::toRoute([
                            'document/add',
                            'id' => $id,
                            't' => $model->id
                        ]);
                        return Html::a('<i class="fa fa-check"></i> ' . Yii::t('app', 'Select'), $url, [
                            'title' => Yii::t('app', 'Select'),
                            'class' => 'btn btn-sm btn-primary',
                            'data-pjax' => '0'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
