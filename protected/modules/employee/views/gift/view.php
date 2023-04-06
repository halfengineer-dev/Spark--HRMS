<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gift */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Gifts'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="gift-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-4">
		
		<?php
echo Html::img($model->giftType->getImageUrl(250), [
    'width' => '250'
])?>
		
		</div>
				<div class="col-md-8">
		
		  <?php

    echo \app\components\TDetailView::widget([
        'id' => 'gift-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ],
            'date:date',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ], 
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
		
		</div>
			</div>
		
       
         <?php  echo $model->description;?>
          
      </div>
	</div>
	 <?php if (User::hasAccess(1000, 'HR')) {?>
	<div class="card">
		<div class="card-body">
		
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

			<div class="gift-panel">
            <?php
    $this->context->startPanel();
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
         </div>
		</div>
	</div>
	  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
         <?php }?>

  </div>