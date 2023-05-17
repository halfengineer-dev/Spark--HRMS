<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Record $searchModel
 */

?>

<?php

Pjax::begin([
    'id' => 'record-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'record-sick',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',

            [
                'attribute' => 'day',
                'format' => 'raw',
                'value' => function ($data) {
                    return date("Y-m-d l", strtotime($data->day));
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
                'attribute' => 'is_sick',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getSickOptions() : null,
                'value' => function ($data) {
                    return $data->getIsSick();
                }
            ],

            'created_on:datetime'
        ]
    ]);
    ?>
  
<?php

Pjax::end();
?>
