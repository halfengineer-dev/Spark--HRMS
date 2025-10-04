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
 * @var app\modules\electricity\models\search\Reading $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php

Pjax::begin([
    'id' => 'reading-pjax-ajax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'reading-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'date:date',
            'time:time',
            [
                'attribute' => 'meter_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('meter_id');
                }
            ],
            /* 'remark',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            /* ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },],*/
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Reading</a>',
                'filter' => false,
                'value' => function ($data) {
                    return $data->getDailyUsage();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Total Charges</a>',
                'filter' => false,
                'value' => function ($data) {
                    return $data->value * $data->getUnitRate();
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

            [
                'class' => TActionColumn::class,
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>

