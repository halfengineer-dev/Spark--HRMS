<?php
use app\components\TActiveForm;
use app\components\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
?>

<div class="wrapper">
	<div class="content-section clearfix">
		<div class="row">
			<div class="col-md-12">
				<div class="panel">
					<div class="panel-heading">
						<h3 class="panel-title">
							<span class="menu-icon"> <i class="fa fa-th-large"></i>
							</span><?php echo "Mark attendance : ".$date; ?>
						
					</h3>
					</div>

					<div class="panel-body">

<?php
$form = TActiveForm::begin([
    'id' => 'mark-record-form'
]);
?>

<div class="row">
							<div class="col-sm-9">
								<div class="d-flex">

									<label>Days&nbsp;&nbsp;</label>
    <?php

    echo $form->field($model, 'day')
        ->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control'
        ],
        'clientOptions' => [
            'maxDate' => date("Y-m-d")
        ]
    ])
        ->label(false);

    echo '&nbsp; &nbsp';
    echo Html::submitButton(Yii::t('app', 'Mark'), [
        'id' => 'mark-record-form-submit',
        'class' => 'btn btn-success'
    ]);
    echo '&nbsp';

    echo Html::submitButton('Sync', [
        'class' => 'btn-success btn btn-sm',
        'id' => 'mark-record-form-submit',
        'name' => 'sync',
        'type' => 'submit'
    ]);
    echo '&nbsp';
    echo Html::submitButton('Mark Holiday', [
        'class' => 'btn-success btn btn-sm',
        'id' => 'mark-record-form-submit',
        'name' => 'mark_holiday ',
        'type' => 'submit'
    ]);

    ?>
</div>
							</div>

						</div>
  <?php TActiveForm::end(); ?>
</div>
<?php Pjax::begin(['id'=>'record-pjax-grid']); ?>
<?php

echo TGridView::widget([
    'id' => 'mark-grid-view',
    'dataProvider' => $searchModel->searchAttendance(Yii::$app->request->queryParams),
    'filterModel' => $searchModel,
    'layout' => '{summary}{items}{pager}',
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'columns' => [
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
        'in_time:time',
        'out_time:time',
        // 'is_verified:boolean',
        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Verify</a>',
            'template' => '{verify}',
            // 'visible' => User::hasRankGreaterThan('1000'),
            'buttons' => [
                'verify' => function ($url, $model, $key) {
                    if ($model->is_verified == true) {
                        $icon = "<span class='fa fa-check''></span>";
                    } else {
                        $icon = "<span class='fa fa-times''></span>";
                    }
                    
                    return Html::a($icon, [
                        'record/verify',
                        'id' => $model->id
                    ]);
                }
            ]
        ],
//         [
//             'class' => 'app\components\ToggleColumn',
//             'attribute' => 'is_verified',
//             'format' => 'boolean',
//             ],
        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{delete}'
        ]
    ]
]);
?>
<?php 
 Pjax::end();?>

			</div>
			</div>
		</div>
	</div>
</div>
