<?php
use app\components\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\jui\DatePicker;
use app\components\TActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\company\models\Company;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Record $searchModel
 */
?>
<div class="wrapper">
	<div class="panel">
		<div class="panel-body">
			<div class="col-sm-6">
		<?php
$form = TActiveForm::begin([
    'id' => 'my-submit-form',
    'action' => [
        'event-list',
        'company_id' => $searchModel->company_id
    ],
    'method' => "GET"
]);
?>
            <?php
            echo $form->field($searchModel, 'company_id')
                ->dropDownList(ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'onchange' => 'this.form.submit()'
            ])
                ->label("Company")?>
          
           
            <?php TActiveForm::end(); ?>
                  </div>
                  
                            	 <?php
                            $form = TActiveForm::begin([
                                'id' => 'my-submit-form',
                                'action' => [
                                    'export',
                                    'company_id' => $searchModel->company_id,
                                    'export' => 1
                                ]
                            ]);
                            ?>
    
	<div class="col-sm-6">

				<label>Month&nbsp;&nbsp;</label> <br>
                 <?php

                echo DatePicker::widget([
                    'name' => 'date',
                    'attribute' => 'date',
                    'value' => date('Y-m'),
                    'dateFormat' => 'yyyy-MM-dd',
                    'options' => [
                        'autoclose' => true,
                        'endDate' => date("Y-m"),
                        'minViewMode' => 'months'
                    ],
                    'clientOptions' => [
                        'maxDate' => 'yyyy-MM',
                        'changeYear' => true,
                        'onchange' => 'this.form.submit()'
                    ]
                ]);
                ?>
			</div>
<?php TActiveForm::end(); ?>
        
		</div>
	</div>
	<div class="panel">
		<div class="panel-body">
<?php Pjax::begin(['id'=>'record-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'record-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'rowOptions' => function ($model) {
            if ($model->isDelayed()) {
                return [
                    'class' => 'danger'
                ];
            }
        },
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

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
                'attribute' => 'events',
                'value' => function ($data) {
                    return $data->getEvents()->count();
                }
            ],
            'in_time:time',
            'out_time:time',
            [
                'attribute' => 'total_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTotalWorkHours();
                }
            ],
            'is_verified:boolean',
            [
                'header' => '<a>User Status</a>',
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
    yii\bootstrap\Modal::begin([
        'id' => 'modal',
        'size' => 'modal-lg',
        'header' => '<strong>Update  Attendence</strong>'
    ]);
    yii\bootstrap\Modal::end();

    $this->registerJs("$(function() {
   $('.openModal').click(function(e) {
     e.preventDefault();
     $('#modal').modal('show').find('.modal-body').load($(this).attr('href'));
   });
});");
    ?>
<?php Pjax::end(); ?>

</div>
	</div>
</div>