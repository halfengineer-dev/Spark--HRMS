<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
?>

<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">
							<span class="menu-icon"> <i class="fa fa-th-large"></i>
							</span><?php

    echo "Mark attendance : " . $date;
    ?>

					</h3>
					</div>
					<div class="card-body">
					<div class="row mt-3">
					<div class="col-sm-3">
                        <?php
                        $form = TActiveForm::begin([
                            'id' => 'my-submit-form'
                        ]);
                        echo $form->field($searchModel, 'company_id')
                            ->dropDownList($searchModel->getCompanyDropdown(), [
                            'prompt' => 'Select company'
                        ])
                            ->label(false)?>


                        <?php

                        TActiveForm::end();
                        ?>
            	</div>
					<div class="col-sm-9">
                         <?php
                        $form = TActiveForm::begin([
                            'id' => 'mark-record-form'
                        ]);
                        ?>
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
        <?php
        TActiveForm::end();
        ?>
</div>
<?php

Pjax::begin([
    'id' => 'record-pjax-grid'
]);
?>
<?php

echo TGridView::widget([
    'id' => 'mark-grid-view',
    'dataProvider' => $searchModel->searchAttendance(Yii::$app->request->queryParams),
    'filterModel' => $searchModel,
    'layout' => '{summary}{items}{pager}',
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
            'class' => 'app\components\grid\TActionColumn',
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
        // [
        // 'class' => 'app\components\ToggleColumn',
        // 'attribute' => 'is_verified',
        // 'format' => 'boolean',
        // ],
        [
            'class' => 'app\components\grid\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{delete}'
        ]
    ]
]);
?>
<?php
Pjax::end();
?>

			</div>
			</div>
		</div>
	</div>
</div>
<script>
$('#record-company_id').on('change', function (e) {
    var optionSelected = $("option:selected", this);
    var valueSelected = this.value;
    var newUrl = "<?php

    echo Url::toRoute([
        'record/mark?cid='
    ])?>"+valueSelected;
    window.location.href = newUrl;
});
</script>