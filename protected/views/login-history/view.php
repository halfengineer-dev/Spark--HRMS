<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\LoginHistory */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Login Histories'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="login-history-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'login-history-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('user_id')
            ],
            'user_ip',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'failer_reason',
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            'code',
            'user_agent',
            'created_on:datetime'
        ]
    ])?>


<?php  ?>

 			<div></div>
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
		
<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model);

$this->context->endPanel();
?>
			
				</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>