<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Record */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meals'),
    'url' => [
        '/meal'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [

        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="record-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'record-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                'day:date',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'start_time:datetime',
                'end_time:datetime',
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?php

        echo $model->description;

        ?>
   
      </div>
	</div>

          <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
        ?>	<div class="card">
		<div class="card-body">
			<div class="record-panel">
            <?php

            $this->context->startPanel();
            $this->context->addPanelUrl('Consumers [' . $model->getConsumers()
                ->count() . ']', Url::toRoute([
                'consumer/list',
                'id' => $model->id
            ]));
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php

    echo CommentsWidget::widget([
        'model' => $model
    ]);
    ?>
</div>