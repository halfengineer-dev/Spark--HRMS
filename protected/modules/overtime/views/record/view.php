<?php
use app\modules\comment\widgets\CommentsWidget;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use app\modules\overtime\widgets\InvitationWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\overtime\models\Record */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Overtimes'),
    'url' => [
        '/overtime'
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
<?php
echo InvitationWidget::widget([
    'model' => $model
]);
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
            /*'title',*/
            'date:date',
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
        <br>
         <?= nl2br($model->description);?>
         <br>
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
            $this->context->addPanel('Employees', 'addedEmployees', 'Employee', $model /* ,null,true */);
            $this->context->addPanel('Requested Employees', 'requestedEmployees', 'Employee', $model, null, false);
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>