<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Feedback */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meals'),
    'url' => [
        '/meal'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="feedback-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'feedback-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                [
                    'attribute' => 'record_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('record_id')
                ],
                [
                    'attribute' => 'main_course',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRatings($data->main_course);
                    }
                ],
                [
                    'attribute' => 'breads',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRatings($data->breads);
                    }
                ],
                [
                    'attribute' => 'dessert',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRatings($data->dessert);
                    }
                ],
                [
                    'attribute' => 'availability',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRatings($data->availability);
                    }
                ],
                [
                    'attribute' => 'overall',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return $data->getRatings($data->overall);
                    }
                ],
            /*'description:html',*/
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
			<div class="feedback-panel">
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