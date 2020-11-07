<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\UserStatus $searchModel
 */

?>
<?php Pjax::begin(['id'=>'user-status-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-status-grid-view',
        'summary' => false,
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            
            'work_pending:html',
            'date:date'
    ]
    ]);
    ?>
<?php Pjax::end(); ?>

