<?php
use app\components\useraction\UserAction;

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
	<div class=" panel panel-info">
		<div class="panel-heading">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>

		<div class=" panel-body ">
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
            'user_agent',
            // 'failer_reason',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'code',
            'created_on:datetime'
        ]
    ])?>
</div>
	</div>


<?php  ?>

</div>