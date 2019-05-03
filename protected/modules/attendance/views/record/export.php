<?php
use app\components\TGridView;
?>
    <?php
   
    echo TGridView::widget([ 
        'id' => 'export-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => true,
        'layout' => '{summary}{items}{pager}',
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'full_name',
            'designation',
              [
                 'attribute' => 'department',
                 'value' => function ($data) {
                 return $data->createdBy->department->title;
                 }
             ], 
             'joining_date',
             'date_of_birth',
              [
                 'attribute' => 'state_id',
                 'format' => 'raw',
                 'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                 'value' => function ($data) {
                 return $data->getStateBadge();
                 }
                 ],
                 [
                     'attribute' => 'bank account',
                     'value' => function ($data) {
                     return $data->banks;
                     }
                     ], 
                     [
                         'attribute' => 'ctc',
                         'value' => function ($data) {
                         return $data->packages;
                         }
                     ],                 
    ],
    ]);
    ?>

