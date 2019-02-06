<?php
use app\components\useraction\UserAction;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="company-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'company-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            'name',
            'logo_file',
            'address',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'created_on:datetime',
            'updated_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  ?>
<div class=" panel ">
				<div class=" panel-body ">
					<div class="col-md-8 col-md-offset-2">

		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>
</div>

				</div>
			</div>
		</div>
	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="company-panel">

<?php
/*
 * $this->context->startPanel();
 * $this->context->addPanel('Clients', 'clients', 'Client',$model);
 *
 * $this->context->endPanel();
 */
?>
				</div>
		</div>
	</div>

</div>
