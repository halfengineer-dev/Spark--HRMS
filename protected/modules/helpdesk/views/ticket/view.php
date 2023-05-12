<?php
use app\models\search\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\helpdesk\widgets\TimerWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
use app\components\TActiveForm;
use kartik\rating\StarRating;
use yii\helpers\Html;
use yii\helpers\Url;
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
		<div class="ticket-view">
            <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-sm-6">
               
                <?php
                if ($model->conclusion != null) {
                    ?>      <div class="card-header">
						<h4>Conclusion :</h4>
					</div>
					<div class="card-body">
						<p><?php echo HtmlPurifier::process($model->conclusion); ?> </p>
					</div>

					<hr />
                    <div class="card ">
                        <div class="card-header">
                            <h4>Rate Us</h4>
                        </div>
                        <div class="card-body rateus_wrapper p-3">
                            <!-- <h6 class="font-weight-normal">Add your Rating</h6> -->
                                <?php
                                $form = TActiveForm::begin([
                                    'id' => 'feedback-form',
                                    'action' => Url::toRoute([
                                        '/helpdesk/ticket/add-feedback',
                                        'id' => $model->id
                                    ]),
                                    'options' => [
                                        'class' => 'row'
                                    ]
                                ]);
                                    // echo $form->errorSummary($model);
                                ?>
                                <div class="col-md-12">
                                    <?php
                                    echo $form->field($model, 'rating')->widget(StarRating::class, [
                                        'pluginOptions' => [
                                            'size' => 'sm',
                                            'stars' => 5,
                                            'min' => 0,
                                            'max' => 5,
                                            'step' => 1
                                        ]
                                    ])->label(false);
                                    ?>
                                    <?= Html::submitButton(Yii::t('app', 'Save') ,['id' => 'feedback-form-submit','class' =>'btn btn-primary']) ?>
                                </div>

                                <?php TActiveForm::end(); ?>
                                <?php }?>
                                <?php
                                if ($model->rating != null) {
                                    ?>

                                   <div class="text-center">
                                        <img src="<?= $this->theme->getUrl('img/thank-you_2.png');?>" class="mx-auto w-25">
                                        <h5 class="mt-3">
                                            for your valuable feedback
                                        </h5>
                                   </div>
                                    
                                <?php
                                }

                                ?>                                                                                                                                                              
                        </div>
                    </div>
				</div>

				<div class="col-sm-6">
				
        
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'ticket-detail-view',
        'model' => $model,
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
            'planned_start_date:date',
            'planned_end_date:date',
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
        <div class="card-header mt-2">
						<h4>Description :</h4>
					</div>
					<div class="card-body">
                        <?php  echo HtmlPurifier::process($model->description);?>
                        </div>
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
if (User::isAdmin() || User::hasDepartment("HR") || User::hasDepartment("IT")) {
    $this->context->addPanel('Tickets', 'tickets', 'Ticket', $model, null, false);
    $this->context->addPanel('Similar', 'similarTickets', 'Ticket', $model, null, false);
    $this->context->addPanel('Assets', 'logs', 'Log', $model, null, false);
}
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
$this->context->endPanel();
?>
                </div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
