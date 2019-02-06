<?php
use app\components\TGridView;
use yii\widgets\Pjax;
?>
<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'share-pjax-grid']); ?>

    <?php
    
    echo TGridView::widget([
        'id' => 'file-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'attribute' => 'name',
                'format' => 'raw',
                'value' => function ($data) {
                    return (string) $data;
                }
            ],
            'size:shortSize',
            'create_time:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'template' => '{view}{update}{delete}',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>