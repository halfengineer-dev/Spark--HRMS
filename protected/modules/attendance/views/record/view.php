<?php

use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;
use app\models\User;
use app\modules\attendance\models\Record;
/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Record */

/* $this->title = $model->label() .' : ' . $model->id; */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
    <div class="card">

        <div class="record-view">
            <?php

            echo BasePageHeader::widget([
                'model' => $model
            ]);
            ?>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <?php

            echo \app\components\TDetailView::widget([
                'id' => 'record-detail-view',
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'day:date',
                    [
                        'attribute' => 'user_id',
                        'format' => 'raw',
                        'value' => $model->getRelatedDataLink('user_id')
                    ],
                    [
                        'attribute' => 'work_type_id',
                        'format' => 'raw',
                        'value' => $model->getWorkType()
                    ],
                    [
                        'attribute' => 'in_time',
                        'format' => 'time',
                        'value' => function ($data) {
                            return $data->getFirstIn();
                        }
                    ],
                    'out_time:time',
                    [
                        'attribute' => 'total_time',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getTotalWorkHours();
                        }
                    ],
                    [
                        'attribute' => 'actual_time',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getActualWorkingHours();
                        }
                    ],
                    [
                        'attribute' => 'roaster_id',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getUserWorkingHours();
                        }
                    ],

                    [
                        'attribute' => 'shift_type_id',
                        'value' => $model->getShiftType()
                    ],
                    [
                        'attribute' => 'type_id',
                        'value' => $model->getType()
                    ],
                    'is_verified:boolean',
                    'is_sick:boolean',
                    'created_on:datetime',
                    [
                        'attribute' => 'created_by_id',
                        'format' => 'raw',
                        'value' => $model->getRelatedDataLink('created_by_id')
                    ],
                    [
                        'attribute' => 'average_time (LAST 30 Days)',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getAverageTime();
                        }
                    ],
                    [
                        'attribute' => 'Leaves (LAST 30 Days)',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getUserLeaves();
                        }
                    ],
                    [
                        'attribute' => 'User Status(LAST 30 Days)',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getUserStatusTime();
                        }
                    ]
                ]
            ]) ?>
        </div>
    </div>
    <?php if (User::isAdmin() || User::hasDepartment('HR')) { ?>
        <div class="card">
            <?php
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
            ?>
        </div>
    <?php } ?>


    <div class="card">
        <div class="card-body">
            <div class="record-panel">

                <?php
                $this->context->startPanel();
                $this->context->addPanel('Previous', 'previousRecords', 'Record', $model, null, false);
                $this->context->addPanel('Events', 'events', 'Event', $model, null, false);
                $this->context->addPanel('ProjectStatus', 'projectStatus', 'ProjectStatus', $model, null, false);
                $this->context->addPanel('UserStatus', 'userStatus', 'UserStatus', $model, null, false);
                $this->context->addPanel('Emails In', 'EmailsIn', 'EmailQueue', $model, 'smtp' /* ,null,true */);
                $this->context->addPanel('Activities', 'feeds', 'Feed', $model, null, false);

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
<?php
yii\bootstrap5\Modal::begin([
    'id' => 'modal',
    'size' => 'modal-lg',
    'title' => 'Update  Attendence'
]);
yii\bootstrap5\Modal::end();

$this->registerJs("$(function() {
   $('#tool-btn-update').click(function(e) {
     e.preventDefault();
     $('#modal').modal('show').find('.modal-body').load($(this).attr('href'));
   });
});");
?>