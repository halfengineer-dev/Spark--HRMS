<?php
use app\base\BasePageHeader;
use app\components\TProgress;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\qa\models\Request;
use app\modules\qa\widgets\TimerWidget;
use app\modules\tails\widgets\TailsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qa'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="request-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>


	<div class="row">
		<div class="col-md-7">

			<div class="card">
				<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'request-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'title',
            /* 'description:html', */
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
                'attribute' => 'priority_id',
                'format' => 'raw',
                'value' => $model->getPriority()
            ],
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'value' => $model->getPlatforms()
            ],
            [
                'attribute' => 'test_plan_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('test_plan_id')
            ],
            [
                'attribute' => 'result',
                'format' => 'raw',
                'value' => $model->getResultBadge()
            ],
            'build_path',
            'build_access:html',
            'planned_start_date:date',
            'planned_end_date:date',
            'estimatedTime',
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => TimerWidget::widget([
                    'model' => $model
                ])
            ],
            'check_date:datetime',
            'created_on:datetime',
            'update_time:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ]
            /*
         * [
         * 'attribute' => 'state_id',
         * 'format' => 'raw',
         * 'value' => $model->getStateBadge()
         * ],
         */
        ]
    ])?>
         <label>Progress (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                echo TProgress::widget([
                    'percent' => $model->progress_id,
                    'barOptions' => [
                        'class' => $model->getProgressContext()
                    ]
                ]);
                ?>
    				<div class="row">
						<div class="col-md-12">
							<div class="text-end mb-2 mt-2">
								<ul class=" float-end btn-group list-inline">
									<li> <?php echo Html::a('Failed',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_FAIL]),['class'=>'btn btn-warning'])?>
					</li>
									<li><?php echo Html::a('Pass',Url::toRoute(['/qa/request/update-result','id' => $model->id, 'result' => Request::RESULT_PASS]),['class'=>'btn btn-warning'])?>
					</li>
								</ul>

							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-header">
								<h4>Description :</h4>
							</div>
							<div class="card-body">
						<?php  echo HtmlPurifier::process($model->description);?>
						</div>

						</div>

					</div>
				</div>
			</div>



		</div>
		<div class="col-md-5">
			<div class="card">
				<div class="card-body">
				<?php

    $class_name = 'app\modules\tails\widgets\TailsWidget';
    if (class_exists($class_name)) {
        ?>
						<div class="col-md-12">
				
				<?=TailsWidget::widget(['type' => $model->platform ,'model' => $model])?>
				
				       </div>
					<?php }?>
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
			<div class="request-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Bugs', 'issues', 'Issue', $model);
$this->context->addPanel('Tasks', 'requestTasks', 'Task', $model /* ,null,true */);
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>



		<?php echo CommentsWidget::widget(['model'=>$model]); ?>
		</div>
