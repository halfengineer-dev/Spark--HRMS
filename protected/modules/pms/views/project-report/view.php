<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap5\Progress;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectReport */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Reports'),
    'url' => [
        'index'
    ]
];

$this->params['breadcrumbs'][] = (string) $model;

?>
<div class="wrapper">
	<div class="card">
		<div class="project-report-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'project-report-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
            /*'title',*/
            /*'content:html',*/
               [
                    'attribute' => 'learnings',
                    'format' => 'html',
                    'value' => function ($model) {
                        return TRichTextEditor::process($model->learnings);
                    }
                ],
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],

                'demo_links:html',
                'comment',

                'show_in_portfolio:boolean',
                [
                    'attribute' => 'current_status_id',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return Progress::widget([
                            'percent' => $model->current_status_id,
                            'label' => $model->current_status_id . '%',
                            'barOptions' => [
                                'class' => $model->project->getContext()
                            ]
                        ]);
                    }
                ],
                // 'next_action',

                [
                    'attribute' => 'project_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('project_id', true)
                ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
        <h5>Content</h5>   
         <?php  echo TRichTextEditor::process($model->content);?>
      <h5>Performance</h5>   
         <?php  echo TRichTextEditor::process($model->performance);?>
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="project-report-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>