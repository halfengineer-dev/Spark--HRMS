<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Withdrawal $searchModel
 */
?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'withdrawal-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'withdrawal-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getExchangedAmount();
                }
            ],
            [
                'attribute' => 'currency_type_id',
                'filter' => isset($searchModel) ? $searchModel->getCurrencyTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getCurrencyType();
                }
            ],
            /* 'transaction',*/
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            /* 'detail:html',*/
            /* 'converted_on:datetime',*/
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
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

