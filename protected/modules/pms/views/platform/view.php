<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Platform */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Platforms'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
    <div class="card">

        <div class="platform-view card-body">
            <?php echo  BasePageHeader::widget(['model'=>$model]); ?>
    </div>
    </div>

    <div class="card">
        <div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'platform-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'title',
            /* 'description:html', */
            /*
             * [
             * 'attribute' => 'state_id',
             * 'format'=>'raw',
             * 'value' => $model->getStateBadge(),],
             */
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  echo $model->description;?>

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
            <div class="platform-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Projects', 'projects', 'Project', $model /* ,null,true */);
$this->context->addPanel('Tasks', 'tasks', 'Task', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
                </div>
        </div>
    </div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
