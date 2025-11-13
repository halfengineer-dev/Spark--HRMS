<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Reading */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Electricities'),
    'url' => [
        '/electricity'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Readings'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="reading-view">
         <?php

        echo \app\components\PageHeader::widget([
            'model' => $model
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'reading-detail-view',
            'model' => $model,
            'attributes' => [
                'id',

                'date:date',
                'value',
                'time:time',
                [
                    'attribute' => 'meter_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('meter_id')
                ],
                /*'remark',*/
            [
                    'attribute' => 'state_id',
                    'format' => 'raw',
                    'value' => $model->getStateBadge()
                ],
                [
                    'attribute' => 'lastReading',
                    'value' => $model->getLastReading()
                ],
                [
                    'attribute' => 'UnitsConsumed',
                    'value' => $model->getUnitsConsumed()
                ],
                'created_on:datetime',
                'updated_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
              <?php

            echo $model->remark;
            ?>
         <?php

        ?>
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
			<div class="reading-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Readings', 'readings', 'Reading', $model /* ,null,true */);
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