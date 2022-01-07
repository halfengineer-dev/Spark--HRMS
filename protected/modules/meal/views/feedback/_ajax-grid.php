<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\meal\models\search\Feedback $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'feedback-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'record_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('record_id');
                }
            ],
            [
                'attribute' => 'main_course',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRatings($data->main_course);
                }
            ],
            [
                'attribute' => 'breads',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRatings($data->breads);
                }
            ],
            [
                'attribute' => 'dessert',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRatings($data->dessert);
                }
            ],
            [
                'attribute' => 'availability',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRatings($data->availability);
                }
            ],
            [
                'attribute' => 'overall',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRatings($data->overall);
                }
            ],
            /* 'description:html',*/
            /* 'created_on:datetime',*/
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

