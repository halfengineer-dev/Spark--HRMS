<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Ticket */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Permission'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="ticket-inde">
			<?=  \app\components\PageHeader::widget(['title' => 'Permission']); ?>
			 </div>

	</div>
	<div class="card ">
		<div class="content-section">
			<div class="card-body">
				<h5> Currently Assigned To User : <?= User::findOne($model->assign_to_id)?></h5>
				
  <?php

echo TGridView::widget([
    'id' => 'team-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'columns' => [
        'id',
        [
            'attribute' => 'full_name',
            'label' => 'Users',
            'format' => 'raw',
            'value' => function ($data) {
            return $data . " " . $data->getIsPresent(true);
            }
        ],
        [
            'attribute' => 'skills',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->userSkills;
            }
        ],
        [
            'attribute' => 'type_id',
            'header' => '<a>Department</a>',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->department;
            }
        ],
        [
            'attribute' => 'Total Tickets',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getTicket()->count();
            }
        ],
        [
            'attribute' => 'Pending Tickets',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getPendingTickets()->count();
            }
        ],
        [
            'attribute' => 'Pending Ticket Hours',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getPendingTicketHours();
            }
        ],
        [
            'attribute' => 'Completed Ticket Hours',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getCompletedTicketHours();
            }
        ],
        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{reassign}',
            'buttons' => [
                'reassign' => function ($url, $model, $key) {
                    $options = [
                        'title' => Yii::t('yii', 'View'),
                        'aria-label' => Yii::t('yii', 'View'),
                        'data-pjax' => '0',
                        'class' => 'btn btn-success'
                    ];
                    return Html::a('<span class="glyphicon glyphicon-share-alt"></span> Reassign', Url::toRoute([
                        'permission/reassign',
                        'id' => Yii::$app->request->get('id'),
                        'assign_to_id' => $model->id
                    ]), $options);
                }
            ]
        ]
    ]
]);
?>
</div>
		</div>
	</div>

</div>



