<?php
use app\components\TActiveForm;
use app\components\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\pms\models\Invoice;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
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
	<div class="user-index">
		<div class=" panel ">

			<header class="panel-heading head-border"> <?php echo Yii::t('app','Projects');?> </header>

			<div class="project-index panel-body">

				<div class=" row mb-20">
		<?php
$form = TActiveForm::begin([
    'action' => ['/pms/report/index','id'=>$client_id],
    'method' => "GET"
]);
?>
     	
			<div class="col-sm-6">
						<label>Company</label>
            <?php
            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
		
<?php TActiveForm::end(); ?>
<?php if($client_id == null){?>
<div class="col-sm-6">
						<div class="well pull-right extended-summary">

							<h4>Total Amount</h4>     
                    
                    Projected Invoices ( USD ): <?php echo Invoice::getProjectedTotal($company_id, $searchModel->manager_id);?><br>
                    Expected Invoices ( USD ):<?php echo Invoice::getExpextedTotal($company_id,$searchModel->manager_id);?><br>

						</div>
					</div>
    <?php }?>    
</div>

				<div class="content-section clearfix">
		<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id'=>'project-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'headerRowOptions' => [
            'name' => 'Total Amount'
        ],
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManagerOptions(): null,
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
            ], */
            [
                'attribute' => 'progress_id',
                'value' => function ($data) {
                    return $data->progress_id;
                }
            ],
            [
                'header' => '<a>Performance</a>',
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'header' => '<a>Total Hours</a>',
                'value' => function ($data) {
                    return $data->getTotalTime();
                }
            ],
            [
                'header' => '<a>Open Tasks</a>',
                'value' => function ($data) {
                    return $data->getOpenTasksCount();
                }
            ],
            [
                'attribute' => 'planned_end_date',
                // 'type' => 'timeago',
                'filter' => false
            ],
            [
                'header' => '<a>All (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getAllMilestone();
                }
            ],
            [
                'header' => '<a>UnPaid (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getAllMilestone() - $data->getPaidInvoices();
                }
            ],
            [
                'header' => '<a>Expected (USD)</a>',
                'filter' => false,
                'value' => function ($data) {

                    return $data->getPendingInvoices();
                }
            ],
            [
                'header' => '<a>Releases</a>',
                'filter' => false,
                'value' => function ($data) {
                    return $data->getReleaseCount();
                }
            ],
            User::hasRole('Manager') ? [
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

</div>

