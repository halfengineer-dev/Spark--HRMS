<?php
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
?>
    <?php

    echo TGridView::widget([
        'id' => 'export-grid-view',
        'dataProvider' => new ArrayDataProvider([
            'allModels' => $items,
        ]),
        'filterModel' => $searchModel,
        'exportable' => true
    ]);
    ?>