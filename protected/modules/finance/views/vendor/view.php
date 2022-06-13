<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Vendor */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Vendors'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="vendor-view">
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
            'id' => 'vendor-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
            /*'title',*/
            'full_name',
                'contact_no:clickToCall',
                'email:email',
            /*'description:html',*/
            'bank_account',
                'bank_ifsc',
                'bank_name',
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
?>
	<div class="card">
		<div class="card-body">
			<div class="vendor-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Transactions', 'transactions', 'Transaction', $model /* ,null,true */);
            $this->context->addPanel('Expenses', 'expenses', 'Expense', $model /* ,null,true */);
            $this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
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