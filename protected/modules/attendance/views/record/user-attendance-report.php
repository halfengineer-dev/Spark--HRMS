<?php
use app\components\grid\TGridView;
use app\modules\attendance\models\Record;
use yii\helpers\Url;
use yii\widgets\Pjax;
use yii\jui\DatePicker;
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
	<div class="card">
		
	 <header class="card-header"> <?php echo Yii::t('app','Attendance Report').' : '. $dates[0].' to '. $dates[1];?> </header>
		<div class="project-index card-body">

			<div class="mb-3">
							 <?php
        TActiveForm::begin([
            'method' => "GET",
            'action' => Url::to([
                'attendance-report'
            ])
        ]);
        ?>
        <div class="row">

					<div class="col-sm-3">
						<div class="">

							<label>Start Date&nbsp;&nbsp;</label> <br>
            <?php

            echo DatePicker::widget([
                'id' => 'picker',
                'name' => 'date',
                'attribute' => 'date',
                'value' => $date,
                // 'dateFormat' => 'yyyy-MM',
                'options' => [
                    'autoclose' => true,
                    'endDate' => date("Y-m-d"),
                    'minViewMode' => 'months'
                ],
                'clientOptions' => [
                    'maxDate' => 'yyyy-MM',
                    'changeYear' => true
                ]
            ]);
            ?>
           </div>
					</div>
					<div class="col-sm-2">
                        <?php

                        echo Html::submitButton(Yii::t('app', 'Ok'), [
                            'id' => 'my-submit-form-submit',
                            'class' => 'btn btn-success mt-3'
                        ]);
                        ?>  
                    </div>
					<?php TActiveForm::end(); ?>
				</div>
			</div>
			<div class="mb-20">

				<ul class="nav nav-tabs">
					<?php $dur = (Yii::$app->request->get('duration')) ? (Yii::$app->request->get('duration')) : 1?>
					<li <?php if($dur == '1'){?> class="active" <?php }?>><a
						href="<?=Url::to(['attendance-report', 'duration' => '1','company_id'=> $company_id])?>">Daily</a></li>
					<li <?php if($dur == '30'){?> class="active" <?php }?>><a
						href="<?=Url::to(['attendance-report', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>
					<li <?php if($dur == '90'){?> class="active" <?php }?>><a
						href="<?=Url::to(['attendance-report', 'duration' => '90','company_id'=> $company_id])?>">3
							Months</a></li>
					<li <?php if($dur == '365'){?> class="active" <?php }?>><a
						href="<?=Url::to(['attendance-report', 'duration' => '365','company_id'=> $company_id])?>">Yearly</a></li>

				</ul>

			</div>

			<div class="content-section">
		<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id'=>'project-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'full_name',
            'email:email',
            [
                'attribute' => 'role_id',
                'filter' => $searchModel->getRoleOptions(),
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('role_id');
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
                'header' => '<a>Department</a>',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'label' => 'Present',
                'value' => function ($data) use ($date) {
                return Record::getAbsentRecordCount($data->id, $date, Record::STATE_PRESENT);
                }
            ],
            [
                'attribute' => 'is_sick',
                'value' => function ($data) use ($date) {
                return Record::getAbsentRecordCount($data->id, $date, null, true);
                }
            ],
            [
                'label' => 'Absent',
                'value' => function ($data) use ($date) {
                return Record::getAbsentRecordCount($data->id, $date, Record::STATE_ABSENT);
                }
            ],
            [
                'label' => 'Leave',
                'value' => function ($data) use ($date) {
                return Record::getAbsentRecordCount($data->id, $date, Record::STATE_LEAVE);
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

				</div>
		</div>
	</div>
</div>
