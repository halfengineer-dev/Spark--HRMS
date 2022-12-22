<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Url;
use app\modules\workflow\widgets\UserAction;
use app\modules\employee\models\AwardNominee;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\AwardNominee */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Award Nominees'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="award-nominee-view">
         <?php
        if (User::hasDepartment('HR') || $model->state_id == AwardNominee::STATE_CANCELLED) {
            echo \app\components\PageHeader::widget([
                'model' => $model
            ]);
        } else {
            echo \app\components\PageHeader::widget([
                'title' => ($model->employee_id) ? $model->employee : ''
            ]);
        }
        ?>
      </div>
	</div>
	<?php

$new = date('');
$year = date('Y-m-d');
?>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'award-nominee-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                [
                    'attribute' => 'event_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('event_id')
                ],
                [
                    'attribute' => 'award_type_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('award_type_id')
                ],
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id')
                ],
                [
                    'attribute' => 'recommended_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('recommended_by_id')
                ],
                [
                    'attribute' => 'attendance',
                    'format' => 'raw',
                    'value' => $model->attendance . '%'
                ],
                'review_rating',
                [
                    'attribute' => 'overall_rating',
                    'format' => 'raw',
                    'value' => $model->overall_rating,
                    'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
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
			<h5>REMARKS:</h5>
         <?= nl2br($model->remark); ?>
        
         <?php

            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
            ?>
      </div>
	</div>
	 <?php if( User::hasDepartment('HR')){?>
	<div class="card">
		<div class="card-body">
			<div class="award-nominee-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanelUrl('User Performance ', Url::toRoute([
                'summary',
                'id' => $model->employee_id
            ]));
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
      <?php }?>
</div>