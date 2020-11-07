<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>
<?php Pjax::begin(['id'=>'project-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'summary' => false,
        'dataProvider' => $dataProvider,
        'filterModel' => false,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'label' => 'Projects',
                'value' => function ($data) {
                    return $data->id . ':' . $data->getRelatedDataLink('title');
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
