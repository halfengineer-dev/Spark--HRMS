<?php
use app\components\MassAction;
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\widgets\Pjax;
use Symfony\Component\VarDumper\Cloner\VarCloner;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Record $searchModel
 */

?>
<div class="row">
	<div class="col-md-3">
        <?php
        $form = TActiveForm::begin([
            'id' => 'my-submit-form',
            'action' => [
                'index',
                'company_id' => $searchModel->company_id
            ],
            'method' => "GET"
        ]);
        ?>
            <?php
            echo $form->field($searchModel, 'company_id')
                ->dropDownList($searchModel->getCompanyDropdown(), [
                'prompt' => 'Select company'
            ])
                ->label("Company")?>
     </div>
</div>
<?php

TActiveForm::end();
?>
<?php

Pjax::begin([
    'id' => 'record-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'record-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'rowOptions' => function ($model) {
            if ($model->isDelayed()) {
                return [
                    'class' => 'lesshour'
                ];
            }
        },
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'attribute' => 'day',
                'format' => 'raw',
                'value' => function ($data) {
                    return date("Y-m-d l", strtotime($data->day));
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'shift_type_id',
                'filter' => isset($searchModel) ? $searchModel->getShiftTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getShiftType();
                }
            ],
            [
                'attribute' => 'events',
                'value' => function ($data) {
                    return $data->getEvents()->count();
                }
            ],
            [
                'attribute' => 'in_time',
                'format' => 'time',
                'value' => function ($data) {
                    return $data->getFirstIn();
                }
            ],
            // 'in_time:time',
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
            'is_verified:boolean',
            [
                'header' => '<a>User Status</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getStatus();
                }
            ],
            'created_on:datetime',
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view}{update}{delete}',
                'buttons' => [
                    'update' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-pencil' title='Update'></span> ", $url, [
                            'class' => 'openModal btn btn-info'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>
    <?php
    yii\bootstrap4\Modal::begin([
        'id' => 'modal',
        'size' => 'modal-lg',
        'title' => 'Update  Attendence'
    ]);
    yii\bootstrap4\Modal::end();

    $this->registerJs("$(function() {
   $('.openModal').click(function(e) {
     e.preventDefault();
     $('#modal').modal('show').find('.modal-body').load($(this).attr('href'));
   });
});");
    ?>
<?php

Pjax::end();
?>
<script>
$('#record-company_id').on('change', function (e) {
    var optionSelected = $("option:selected", this);
    var valueSelected = this.value;
    var newUrl = "<?php

    echo Url::toRoute([
        'record/index?company_id='
    ])?>"+valueSelected;
    window.location.href = newUrl;
});
</script>
