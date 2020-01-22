<?php
use app\models\search\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\helpdesk\widgets\TimerWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tickets'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
    <div class="card">

        <div class="ticket-view card-body">
            <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
            <div class="col-sm-6">
                <div class="row">
                    <div class="col-sm-12">
                <?php
    if ($model->conclusion != null) {
        ?>      <div class="card-header">
                            <h4>Conclusion :</h4>
                        </div>
                        <div class="panel-body">
                            <p><?php echo HtmlPurifier::process($model->conclusion); ?> </p>
                        </div>

                        <hr />
                        <?php }?>
                
                <div class="card-header">
                            <h4>Description :</h4>
                        </div>
                        <div class="card-body">
                        <?php  echo HtmlPurifier::process($model->description);?>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-sm-6">
        
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'ticket-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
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
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
            'start_date:date',
            'end_date:date',
            'EstimatedTime',
            [
                'attribute' => 'actual_time',
                'format' => 'raw',
                'value' => TimerWidget::widget([
                    'model' => $model
                ])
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

        </div>

    </div>
    <div class="card">
        
       <?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions()
    ]);
    ?>

    </div>

    <div class="card">
        <div class="card-body">
            <div class="ticket-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
if (User::isAdmin() || User::hasDepartment("HR") || User::hasDepartment("IT"))
    $this->context->addPanel('Tickets', 'tickets', 'Ticket', $model, null, false);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
                </div>
        </div>
    </div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
