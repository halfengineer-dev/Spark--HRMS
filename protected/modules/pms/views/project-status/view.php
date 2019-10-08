<?php
use app\modules\workflow\widgets\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\base\BasePageHeader;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="project-status-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'project-status-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'date:date',
            'workTime',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
           // 'rate',
           /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ], */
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
<div class="panel">
    <div class="panel-body">
<div class="row">
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-heading">
                <h4 class="my-0">Work Done</h4>
            </div>
            <div class="panel-body bg-grey-clr">
                <p>
                        <?php
                        echo $model->work_done;
                        ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-heading">
                <h4 class="my-0">Work Pending</h4>
            </div>
            <div class="panel-body bg-grey-clr">
                <p>
                    <?php

                    echo $model->work_pending;
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>
</div>
</div>
            
<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => Yii::$app->user->identity->hasRole('Manager')
]);
?>

		



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="project-status-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */
);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
<?php echo CommentsWidget::widget(['model'=>$model]); ?>
		
	</div>
</div>
