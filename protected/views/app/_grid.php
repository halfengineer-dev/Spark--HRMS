<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\App $searchModel
 */

?>

<?php Pjax::begin(['id'=>'app-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'app-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',
            'url:url',
            /* 'description:html',*/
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
                'attribute' => 'created_on',
                'format' => 'datetime',
                'visible' => User::isAdmin()
            ],
            /* 'updated_on:datetime',*/
            /* [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },],*/

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => User::isAdmin() ? '{view} {update} {delete}' : ''
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>