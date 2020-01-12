<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\widgets\TimerWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="task-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
			
		<div class="text-red">
				<h4><?= $message ?></h4>
			</div>
			

      </div>
	</div>
		<?php if ($model->project->state_id == Project::STATE_HOLD) {?>
			<div class="alert alert-danger"
		style="text-align: center; color: red;">
		<h3> <?php  echo Html::encode( $model->project ); ?> is ON HOLD state</h3>
	</div>
		<?php } ?>
	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-sm-6">
				<div class="row">
					<div class="col-sm-12">
            				<?php
                if ($model->conclusion != null) {
                    ?>		<div class="panel-heading">
							<h4>Conclusion : </h4>
						</div>
						<div class="panel-body">
							<p><?php echo HtmlPurifier::process($model->conclusion); ?> </p>
						</div>

						<hr />
						<?php }?>
						
					
					<div class="panel-heading">
							<h4>Description :</h4>
						</div>
						<div class="panel-body">
							<p> <?php  echo HtmlPurifier::process($model->description);?></p>
						</div>
					</div>
				</div>


			</div>

			<div class="col-sm-6">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'task-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-striped table-bordered detail-view'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],

            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('platform_id')
            ],
            'start_date:date',
            'end_date:date',
            'estimatedTime',

            [
                'attribute' => 'milestone_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('milestone_id')
            ],
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => TimerWidget::widget([
                    'model' => $model
                ])
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority('priority_id')
            ],
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            [
                'attribute' => 'test_request_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('test_request_id')
            ],
            'duplicate_id'
            // 'conclusion',
        ]
    ])?>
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
<div class=" panel ">
		<div class=" panel-body ">
			<div class="task-panel">
<?php
$this->context->startPanel();
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
$this->context->addPanel('TaskLinks', 'taskLinks', 'TaskLink', $model /* ,null,true */);
$this->context->addPanel('Commits', 'commits', 'Commit',$model /* ,null,true */);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
</div>

