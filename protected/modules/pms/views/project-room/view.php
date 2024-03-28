<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectRoom */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Rooms'),
    'url' => [
        'index'
    ]
];

$this->params['breadcrumbs'][] = (string) $model;

?>
<div class="wrapper">
	<div class="card">
		<div class="project-room-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php
        echo \app\components\TDetailView::widget([
            'id' => 'project-room-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                // 'title',

                [
                    'attribute' => 'project_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('project_id', true)
                ],
                [
                    'attribute' => 'room_id',
                    'format' => 'url',
                    'value' => $model->getUpworkUrl()
                ], 'account',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
        
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="project-room-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Upwork Emails', 'inboxEmails', 'Email', $model /* ,null,true */);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>