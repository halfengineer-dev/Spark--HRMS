<?php
use app\modules\comment\widgets\CommentsWidget;
use app\models\File;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\vaccination\models\Record */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Vaccinations'),
    'url' => [
        '/vaccination'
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
                    'attribute' => 'dose_type_id',
                    'value' => $model->getDoseType()
                ],
                [
                    'attribute' => 'vaccine_type_id',
                    'value' => $model->getVaccineType()
                ],
                [
                    'attribute' => 'user_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('user_id')
                ],
                'place',
                [
                    'attribute' => 'next_date',
                    'format' => 'datetime',
                    'value' => $model->next_date,
                    'visible' => isset($model->next_date) ?? false
                ],
                [
                    'attribute' => 'certificate_file',
                    'format' => 'raw',
                    'value' => ($model->certificate_file != null) ? File::findByKey($model->certificate_file)->linkify() : ""
                ],
               /*  [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ], */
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
         <?php  ?>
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
			<div class="record-panel">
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