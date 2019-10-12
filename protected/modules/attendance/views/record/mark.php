<?php
use app\components\TActiveForm;
use app\components\TGridView;
use yii\helpers\Html;
?>

<div class="wrapper">
	<div class="content-section clearfix">
		<div class="row">
			<div class="col-md-12">
				<div class="panel">
					<div class="panel-heading bg-warning">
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
        'type' => 'submit',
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
<?php

echo TGridView::widget([
    'id' => 'mark-grid-view',
    'dataProvider' => $model->searchAttendance($model->company_id, Yii::$app->request->queryParams),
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
        [
            'attribute' => 'in_time',
            // 'format' => 'time',
            'value' => function ($data) {
                return ($data->in_time != null) ? $data->in_time : "";
            }
        ],
        [
            'attribute' => 'out_time',
            // 'format' => 'time',
            'value' => function ($data) {
                return ($data->out_time != null) ? $data->out_time : "";
            }
        ],
        'is_verified:boolean',
        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{delete}'
        ]
    ]
]);
?>

			</div>
			</div>
		</div>
	</div>
</div>
