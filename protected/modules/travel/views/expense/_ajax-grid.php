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
 * @var app\modules\travel\models\search\Expense $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'expense-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'expense-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'amount',
                'value' => function ($data) {
                    return Yii::$app->formatter->asCurrency($data->amount, $data->currency->name ?? 'INR');
                },
                'format' => 'raw'
            ],
        /* 'reason:html',*/
                /* ['attribute' => 'file','filter'=>$searchModel->getFileOptions(),
                 'value' => function ($data) { return $data->getFileOptions($data->file);  },],*/
                [
                'attribute' => 'mode',
                'filter' => isset($searchModel) ? $searchModel->getModeOptions() : null,
                'value' => function ($data) {
                    return $data->getMode();
                }
            ],
            [
                'attribute' => 'request_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('request_id');
                }
            ],
            [
                'attribute' => 'route_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('route_id');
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
            'created_on:datetime',
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/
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

