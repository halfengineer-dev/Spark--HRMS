<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Gratuity */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Gratuity'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="gratuity-view">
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
            'id' => 'gratuity-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'amount',
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id')
                ],
                'duration',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
                'from_date:date',
                'to_date:date',
                'paid_on:date',
                'transaction_no',
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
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
	<?php if(User::hasAccess(5000,'HR') || User::hasAccess(5000,'Finance')){?>
	<div class="card">
		<div class="card-body">
			<div class="gratuity-panel">
            <?php
    $this->context->startPanel();
    $this->context->addPanel('Previous', 'previousevents', 'Gratuity', $model, null, false);
    $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
         </div>
		</div>
	</div>
<?php }?>
  <?=CommentsWidget::widget(['model' => $model]);?>
  </div>