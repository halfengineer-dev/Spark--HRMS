<?php
use app\modules\comment\widgets\CommentsWidget;
use app\models\User;
use yii\helpers\Url;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\WfhRequest */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'HRIS'),
    'url' => [
        '/asset'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Wfh Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="wfh-request-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'wfh-request-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
            /*'description:html',*/


                [
                    'attribute' => 'user_id',
                    'format' => 'raw',
                    'value' => $model->assignTo
                ],
                [
                    'label' => 'Conclusion',
                    'format' => 'raw',
                    'value' => $model->conclusion,
                    'visible' => ! empty(($model->conclusion))
                ],
                [
                    'attribute' => 'contact_no',
                    'format' => 'raw',
                    'value' => ($model->assignTo->profile) ? $model->assignTo->profile->contact_no : ''
                ],
                'alternate_contact',
                'address',
                [
                    'attribute' => 'type_id',
                    'format' => 'raw',
                    'value' => $model->getType()
                ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ],
                'approved_on:datetime',
                'completed_on:datetime'
            ]
        ])?>
         <?php  echo $model->description;?>
      </div>
	</div>
	
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);

        ?>
	<div class="card">
		<div class="card-body">
			<div class="wfh-request-panel">

            <?php
            $this->context->startPanel();
            if (User::hasRankGreaterThan(5000)) {
                $this->context->addPanelUrl('Devices', Url::toRoute([
                    '/asset/log/user-logs',
                    'id' => $model->user_id,
                    "state" => true
                ]));
            }
            $this->context->addPanel('Previous', 'previousAll', 'WfhRequest', $model /* ,null,true */);
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();

            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>