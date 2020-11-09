<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\Goal $searchModel
 */

?>

<div class="wrapper">
	<div class="card">
		<div class="goal-index">
               		<?=  \app\components\PageHeader::widget(['title' => 'Low Performance Feedbacks']); ?>                
        </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="content-section">
	
<?php Pjax::begin(['id'=>'feedback-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'feedback-grid-view',
        'dataProvider' => $dataProvider,
        'exportable' => (User::isAdmin() || User::hasDepartment('HR')) ? true : false,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'month_year:date',
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            /* 'comment:html',*/
            'performance',
            'skill',
            'hardwork',
            'attitude',
            'communication',
            'punctuality',
            'manegerial_ability',
            [
                'attribute' => 'rating',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getOverallRate();
                }
                ],
                [
                    'attribute' => 'department_id',
                    'format' => 'raw',
                    'value' => function ($data) {
                    return $data->goal->user->department;
                    }
                    ],
               
            /* 'workload',*/
            /* 'training_ability',*/
            /* 'others:html',*/
            /* 'training_required:html',*/
            /* 'data:html',*/
             
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            
           /*  [
                'attribute' => 'manager_id',
                'value' => function ($data) {
                    return $data->getManager();
                }
            ],  */
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
			</div>
		</div>
	</div>
</div>
