<?php
use app\components\grid\TActionColumn;
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\travel\models\search\Event $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'event-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

echo TGridView::widget([
        'id' => 'event-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            'start_time:datetime',
            'end_time:datetime',
            [
                'attribute' => 'amount',
                'value' => function ($data) {
                    return Yii::$app->formatter->asCurrency($data->getAmount(), $data->currency->name ?? 'INR');
                },
                'format' => 'raw'
            ],
            [
                'attribute' => 'request_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('request_id');
                }
            ],
            /* [
				'attribute' => 'route_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('route_id');  },
				],*/
            /* [
				'attribute' => 'currency_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('currency_id');  },
				],*/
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
            'created_on:datetime',
            /* 'updated_on:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
	/* [
        'attribute' => 'comment',
        'label' => 'Comment',
        'format' => 'raw',
        'value' => function ($data) {
            return Comment::getLastComment($data);
        }
    ],*/

            [
                'class' => TActionColumn::class,
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

