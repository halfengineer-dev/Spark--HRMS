<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Permission */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Permissions'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="permission-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-sm-6">
			<?php if($model->conclusion){ ?>
			<p>
						<strong>CONCLUSION : </strong> <?php echo $model->conclusion;?>  </p> 
					<?php }?>
				
				<div class="card-header">
						<h4>Description :</h4>
					</div>
					<div class="card-body">
					<?php  echo HtmlPurifier::process($model->description);?>
					</div>
		</div>
				<div class="col-sm-6">
		
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'permission-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
                'attribute' => 'helpdesk_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('helpdesk_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority('priority_id')
            ],
            'planned_start_date:datetime',
            'planned_end_date:datetime',
            'expired_date:datetime',
            'created_on:datetime',
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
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
	<div class="card">
		<div class="card-body">
			<div class="permission-panel">

<?php
$this->context->startPanel();
if (User::isAdmin() || User::hasDepartment("HR") || User::hasDepartment("IT")) {
    $this->context->addPanel('Permissions', 'permissions', 'Permission', $model, null, false);
    $this->context->addPanel('Similar', 'similarPermissions', 'Permission', $model, null, false);
}
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
