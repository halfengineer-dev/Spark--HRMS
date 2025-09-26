<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Charges */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Electricities'),
    'url' => [
        '/electricity'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Charges'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="charges-view">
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
            'id' => 'charges-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'unit_rate',
                'valid_from:date',
                'valid_to:date',
            /*'description:html',*/
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/

             [
                    'attribute' => 'type_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('type_id')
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

        echo $model->description;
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
			<div class="charges-panel">
            <?php
            $this->context->startPanel();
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