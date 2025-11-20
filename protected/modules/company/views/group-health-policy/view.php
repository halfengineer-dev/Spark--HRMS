<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\GroupHealthPolicy */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        '/company'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Group Health Policies'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="group-health-policy-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'group-health-policy-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'policy_number',
                'start_date:date',
                'end_date:date',
            /*'description:html',*/
                'company_name',
                'product_name',
                'total_lives',
                'sum_insured',
                'basic_premium',
                'stamp_duty',
                'total_premium',
                'agency_broker_code',
                'agency_broker_name',
                'agent_mobile',
                'agent_email:email',
                [
                    'attribute' => 'company_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('company_id')
                ],
            /* [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			], */
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ],
                'created_on:datetime',
                'updated_on:datetime'
            ]
        ])?>
         <?php  echo $model->description;?>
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
			<div class="group-health-policy-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>