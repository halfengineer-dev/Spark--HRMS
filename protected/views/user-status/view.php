<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\models\UserStatus */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'User Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="user-status-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'user-status-detail-view',
        'model' => $model,
        'columns' => 2,
        'attributes' => [
            'id',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            //'date:date',
            'workTime',
            'extraTime',
            'finalTime',
            [
                'attribute' => 'Total Hours',
                'format' => 'raw',
                'value' => function ($data) {

                    return $data->getTotalTime();
                }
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

	<div class="row">
		<div class="col-md-4">
			<div class="card">
				<div class="card-header">
					<h4 class="my-0">Work Done</h4>
				</div>
				<div class="card-body">
					<p>
                      <?php
                      echo TRichTextEditor::process($model->work_done);
                    ?>
                </p>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-header">
					<h4 class="my-0">Extra Work</h4>
				</div>
				<div class="card-body">
					<p>
                   <?php

                   echo TRichTextEditor::process($model->extra_work);
                ?>
                </p>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-header">
					<h4 class="my-0">I Learned Today</h4>
				</div>
				<div class="card-body">
					<p>
                      <?php
                      echo TRichTextEditor::process($model->work_pending);
                    ?>
                </p>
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
	<div class="card">
		<div class="card-body">
			<div class="user-status-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Previous', 'previousAll', 'UserStatus', $model,null,false);
$this->context->addPanel('Project Status', 'currentProjectStatus', 'ProjectStatus', $model, null, false);
$this->context->addPanel('GitMerges', 'gitMerges', 'Merge', $model);
$this->context->addPanel('GitEvents', 'gitEvents', 'Event', $model);
$this->context->addPanel('GitCommits', 'gitCommits', 'Commit', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
