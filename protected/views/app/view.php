<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\models\User;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\models\App */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Apps'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="app-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-2 d-flex align-items-center justify-content-center">
				 <?php
    echo Html::img($model->getImageUrl(100), [
        'class' => 'img-fluid',
        'alt' => $model
        // 'width' => '150',
    ])?>
				</div>
				<div class="col-md-10">
				 <?php

    echo \app\components\TDetailView::widget([
        'id' => 'app-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'url:url',
              /*   'description:html', */
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
           /*  [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ], */
                'created_on:datetime',
            'updated_on:datetime',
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
         <?php
        if (User::isAdmin()) {
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
        }
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="app-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
        
  <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  </div>