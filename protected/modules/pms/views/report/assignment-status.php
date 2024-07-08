<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report')
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Assignment')
];
?>
<div class="wrapper">


	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Assignment');?> </header>
		<div class="card-body">
			<div class=" mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'action' => Url::to([
                'assignment-status'
            ]),
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
<div class="col-sm-3">
					<label>Start Date&nbsp;&nbsp;</label> <br>
            <?php

            echo DatePicker::widget([
                'id' => 'picker' . time(),
                'name' => 'date',
                'attribute' => 'date',
                'value' => $date,
                'options' => [
                    'autoclose' => true,
                    'endDate' => date("Y-m-d"),
                    'minViewMode' => 'months',
                    'onchange' => 'this.form.submit()'
                ],
                'clientOptions' => [
                    'maxDate' => 'yyyy-MM',
                    'changeYear' => true
                ]
            ]);
            ?>
				</div>
				<div class="col-sm-2">
					<label>Min Hours</label>
            <?php
            echo Html::textInput('minhours', $minhours, [

                'class' => 'form-control'
                // 'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
				<div class="col-sm-2">
					<label>Max Hours</label>
            <?php
            echo Html::textInput('maxhours', $maxhours, [

                'class' => 'form-control'
                // 'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>

				<div class="col-sm-2">
            <?php
            echo Html::submitButton(Yii::t('app', 'OK'), [
                'id' => 'my-submit-form-submit',
                'class' => 'btn btn-success mt-3'
            ]);
            ?>  
         </div>
<?php TActiveForm::end(); ?>
        
</div>
			<div class="content-section">
				
    <?php

    echo TGridView::widget([
        'id' => 'user-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'showFooter' => User::hasRankGreaterThan(5000),
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'full_name',
                'format' => 'raw',
                'value' => function ($data) use ($date) {
                    return $data->linkify() . " " . $data->getIsPresent(true, $date);
                }
            ],
            [
                'attribute' => 'role_id',
                'filter' => $searchModel->getRoleOptions(),
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('role_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'header' => '<a>Department</a>',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'header' => 'Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTasks()->count();
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => 'Task Estimated  Hours',
                'format' => 'raw',
                'value' => function ($data) use ($date) {
                    return round($data->getTaskEstimatedTimeByDate($date) / 3600, 2);
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => 'Task Work Hours',
                'format' => 'raw',
                'value' => function ($data) use ($date) {
                    return round($data->getTaskTimeByDate($date) / 3600, 2);
                }
            ],

            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => 'Status Work Hours',
                'format' => 'raw',
                'value' => function ($data) use ($date) {
                    return round($data->getPmsProjectStatusTimeByDate($date) / 3600, 2);
                }
            ],
            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{see}',
                'buttons' => [
                    'see' => function ($url, $model, $key) {
                        return Html::a('View', Url::toRoute([
                            '/pms/task/index?Task[assign_to_id]=' . $model->id
                        ]), [
                            'class' => 'btn btn-primary'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>


			</div>
		</div>
	</div>

</div>
