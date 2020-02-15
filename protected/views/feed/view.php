<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;

/* @var $this yii\web\View */
/* @var $model app\models\Feed */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feeds'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="feed-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<p>
						<strong>CONTENT : </strong> <?php echo $model->content;?></p>
				</div>

				<div class="col-md-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'feed-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered table-striped'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
            /*'content:html',*/
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            'model_type',
            'model_id',
            'user_ip',
            'user_agent',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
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
            'states' => $model->getStateOptions()
        ]);
        ?>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	
</div>
