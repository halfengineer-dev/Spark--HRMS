<?php
use app\components\useraction\UserAction;

/* @var $this yii\web\View */
/* @var $model app\models\Log */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Logs'),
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
        'id' => 'log-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'error',
            /* 'api:html', */
            /*'description:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            'link',
          /*   [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ], */
            'created_on:datetime'
            /*
         * [
         * 'attribute' => 'create_user_id',
         * 'format'=>'raw',
         * 'value' => $model->getRelatedDataLink('create_user_id'),
         * ],
         */
        ]
    ])?>


<?php  echo $model->description;?>
 			
	</div>
	</div>
</div>
