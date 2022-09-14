

<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Platform;
use app\modules\pms\models\Project;
use yii\bootstrap\Progress;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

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
		<header class="card-header"> <?php echo Yii::t('app','Missing Payments Report');?> </header>
		<div class="project-index card-body">
         <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
        <div class="col">
				<label>Milestone Type</label>
            <?php
            echo Html::dropDownList('milestone_type', Html::encode($milestone_type), (Milestone::getTypeOptions()), [
                'prompt' => '---Select Milestone Type---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
			<div class="col">
				<label>Manager</label>
            <?php
            echo Html::dropDownList('manager_id', Html::encode($manager_id), (Project::getManagerOptions()), [
                'prompt' => '---Select Manager---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
			<div class="col">
				<label>Company</label>
            <?php
            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
         </div>
			<div class="col">
				<label>Platform</label>
            <?php
            echo Html::dropDownList('platform_id', Html::encode($platform_id), ArrayHelper::map(Platform::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Platform---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
         </div>
			<div class="col">
            <?php
            echo Html::submitButton(Yii::t('app', 'Ok'), [
                'id' => 'my-submit-form-submit',
                'class' => 'btn btn-success mt-4'
            ]);
            ?>  
         </div>
         <?php TActiveForm::end(); ?>
         <ul class="nav nav-tabs">
				<li <?php if($duration == '30'){?> class="active" <?php }?>><a
					href="<?=Url::to(['missing', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>
				<li <?php if($duration == '90'){?> class="active" <?php }?>><a
					href="<?=Url::to(['missing', 'duration' => '90','company_id'=> $company_id])?>">Quaterly</a></li>
			</ul>
			<div class="content-section">
            <?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id'=>'project-pjax-grid']); ?>
            <?php
            echo TGridView::widget([
                'id' => 'project-grid-view',
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'headerRowOptions' => [
                    'name' => 'Total Amount'
                ],
                'rowOptions' => function ($model, $index, $widget, $grid) {
                    if ($model->getPerformance() < 50)
                        return [
                            'data-id' => $model->id,
                            'style' => "cursor:pointer;",
                            'class' => 'lesshour',
                            'data-url' => $model->getUrl()
                        ];
                    else
                        return [
                            'data-id' => $model->id,
                            'style' => "cursor:pointer;",
                            'class' => 'normal',
                            'data-url' => $model->getUrl()
                        ];
                },
                'showFooter' => (! $client_id || User::hasRankGreaterThan(10000)),
                'footerRowOptions' => [
                    'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
                ],
                'columns' => [
                    'id',
                    'title',
                    [
                        'attribute' => 'manager_id',
                        'format' => 'raw',
                        // 'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                        'value' => function ($data) {
                            return $data->getRelatedDataLink('manager_id');
                        }
                    ],
                     /*   [
                           'attribute' => 'type_id',
                           'format' => 'raw',
                           'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                           'value' => function ($data) {
                               return $data->getRelatedDataLink('type_id');
                           }
                       ], */
                    [
                        'attribute' => 'platform_id',
                        'format' => 'raw',
                        // 'filter' => isset($searchModel) ? $searchModel->getProjectPlatforms() : null,
                        'value' => function ($data) {
                            return $data->getProjectPlatformsList();
                        }
                    ],
                    [
                        'attribute' => 'priority_id',
                        'format' => 'raw',
                        'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                        'value' => function ($data) {
                            return $data->getPriorityBadge();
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
                      /*  'created_on:datetime',
                       [
                           'attribute' => 'company_id',
                           'format' => 'raw',
                           'value' => function ($data) {
                               return $data->getRelatedDataLink('company_id');
                           }
                       ], 
                       [
                           'attribute' => 'progress_id',
                           'value' => function ($data) {
                               return $data->progress_id;
                           }
                       ],*/
                       


                    [
                        'attribute' => 'progress_id',
                        'format' => 'raw',
                        'value' => function ($model) {

                            return Progress::widget([
                                'percent' => $model->progress,
                                'barOptions' => [
                                    'class' => $model->getProgressContext()
                                ],
                                'label' => $model->progress
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'performance',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Progress::widget([
                                'percent' => $model->performance,
                                'barOptions' => [
                                    'class' => $model->getContext()
                                ],
                                'label' => $model->performance
                            ]);
                        }
                    ],
                    [
                        'class' => 'app\components\grid\TSumColumn',
                        'header' => '<a> Unbilled Hours </a>',
                        'value' => function ($data) {
                            return $data->getTotalUnbilledHours();
                        }
                    ],
                    [
                        'header' => '<a>Last Payment </a>',
                        'value' => function ($data) {
                            $invoice = $data->getLastPaymentDate();
                            return $invoice ? $invoice->paid_on : '';
                        }
                    ],
                    [
                        'header' => '<a>Total Hours</a>',
                        'value' => function ($data) {
                            return $data->getTotalTime();
                        }
                    ],

                    [
                        'class' => 'app\components\grid\TSumColumn',
                        'header' => '<a>All (USD)</a>',
                        'filter' => false,
                        'visible' => (! $client_id),
                        'value' => function ($data) {

                            return $data->getMilestonesTotal();
                        }
                    ],
                    [
                        'class' => 'app\components\grid\TSumColumn',
                        'header' => '<a>unPaid (USD)</a>',
                        'filter' => false,
                        'visible' => (! $client_id),
                        'value' => function ($data) {

                            return $data->getMilestonesTotal() - $data->getPaidInvoices();
                        }
                    ],
                    [
                        'class' => 'app\components\grid\TSumColumn',
                        'header' => '<a>Expected (USD)</a>',
                        'filter' => false,
                        'visible' => (! $client_id),
                        'value' => function ($data) {

                            return $data->getPendingInvoices();
                        }
                    ],

                    User::hasRankGreaterThan(9000) ? [
                        'class' => 'app\components\TActionColumn',
                        'header' => '<a>Actions</a>'
                    ] : [
                        'class' => 'app\components\TActionColumn',
                        'template' => '{view}',
                        'header' => '<a>Actions</a>'
                    ]
                ]
            ]);
            ?>
            <?php Pjax::end(); ?>
         </div>
		</div>
	</div>
</div>

