<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Meeting */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meetings'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="meeting-view">
			<?php

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'meeting-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            'date:datetime',
            [
                'attribute' => 'room_id',
                'value' => function ($data) {
                    return $data->getRoom();
                }
            ],

            [
                'attribute' => 'priority_id',
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            [
                'attribute' => 'client_id',
                'value' => $model->getMeeting()
            ],
            'start_date',
            'end_date',
            'actualTime',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

<?php

echo TRichTextEditor::process($model->description);
?>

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
			<div class="meeting-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>
<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>

</div>
