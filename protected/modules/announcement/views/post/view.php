<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\Post */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Announcements'),
    'url' => [
        '/announcement'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Posts'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="post-view">
					<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<p>
						<strong>CONTENT: </strong> <?php  echo $model->content;?></p>
				</div>

				<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'post-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            /*'content:html',*/
            'is_sticky:boolean',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'end_time:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

</div>
			</div>


		</div>
	</div>
 <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasAccess(1000, 'HR')
]);
?>
 


	<div class="card">
		<div class="card-body">
			<div class="post-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('PostUsers', 'postUsers', 'PostUser', $model /* ,null,true */);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
