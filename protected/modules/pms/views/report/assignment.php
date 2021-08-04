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
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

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
                'assignment'
            ]),
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
        				<div class="col-sm-4">
					<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',

                'class' => 'form-control'
                // 'onchange' => 'this.form.submit()'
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
                'class' => 'btn btn-success mt-4'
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

        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'full_name',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->linkify() . " " . $data->getIsPresent(true);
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
                'header' => 'Pending Requests',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingRequests()->count();
                }
            ],
            [
                'header' => 'Pending Work Hours',
                'format' => 'raw',
                'value' => function ($data) {
                    return Yii::$app->formatter->asHours($data->getPendingTasks()
                        ->sum('estimated_time'));
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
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
