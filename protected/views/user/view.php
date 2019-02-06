<?php
use app\components\useraction\UserAction;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;

/* @var $this yii\web\View */
/* @var $model app\models\User */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading">
<?php

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>
</div>

		<div class="panel-body">

			<div class="widget light-widget ">
				<div class="user-view">

    <?php
    
    echo \app\components\TDetailView::widget([
        'model' => $model,
        
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'full_name',
            'email:email',
            [
                'attribute' => 'role_id',
                'format' => 'html',
                'value' => $model->getRoleOptions($model->role_id)
            ],
           /*  [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            
            ], */
            'last_visit_time:datetime',
            /* 'last_action_time:datetime',
            'last_password_change:datetime', */
            'created_on:datetime',
            'updated_on:datetime'
        
        ]
    ])?>
   
				</div>



			</div>
		</div>

		<div class=" panel ">
  
<?php

if ($model->id == Yii::$app->user->id) {
    
    $this->context->startPanel();
    $this->context->addPanel('Recent Activities', 'feeds', 'Feed', $model);
    $this->context->addPanel('Messages', 'messages', 'Message', $model, null, false);
    $this->context->addPanel('Tickets', 'tickets', 'Ticket', $model, null, false);
    $this->context->addPanel('Tasks', 'tasks', 'Task', $model, null, false);
    $this->context->addPanel('Projects', 'projects', 'Project', $model, null, false);
    
    $this->context->addPanel('LoginHistory', 'loginHistories', 'LoginHistory', $model, null, false);
    $this->context->addPanel('Files', 'userFiles', 'File', $model, null, false);
    
    $this->context->endPanel();
}
?>
 </div>



	
</div>