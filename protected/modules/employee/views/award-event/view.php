<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Url;
use app\modules\employee\models\AwardEvent;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\AwardEvent */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Award Events'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="award-event-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'award-event-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                'date:date',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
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
			<div class="award-event-panel">
            <?php
            if (User::hasAccess(5000, 'HR')) {
                $count = '[' . $model->getAwardNominees()->count() . ']';
            } else {
                $count = '';
            }
            $this->context->startPanel();
            if (($model->state_id == AwardEvent::STATE_ACTIVE) || (User::hasDepartment('HR') && User::hasRankGreaterThan(5000))) {
                $this->context->addPanelUrl('Nominees ' . $count, Url::toRoute([
                    'nominee',
                    'id' => $model->id
                ]));
            }
            if (User::hasDepartment('HR')) {
                $this->context->addPanel('Awards', 'awards', 'Award', $model, null, false);
                $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            }
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>