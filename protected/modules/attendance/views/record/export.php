<?php
use app\components\grid\TGridView;
?>
    <?php

    echo TGridView::widget([
        'id' => 'export-grid-view',
        'dataProvider' => $dataProvider,
        'exportable' => true
    ]);
    ?>