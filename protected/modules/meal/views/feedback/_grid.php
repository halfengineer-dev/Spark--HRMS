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
 * @var app\modules\meal\models\search\Feedback $searchModel
 */

?>

<?php Pjax::begin(['id'=>'feedback-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => user::hasDepartment('HR'),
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
            
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>