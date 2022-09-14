<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\company\models\Company;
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

		<header class="card-header"> <?php

echo Yii::t('app', 'Performance Report');
?> </header>

		<div class="project-index card-body">

			<div class="mb-20">
		<?php
$form = TActiveForm::begin([
    'method' => "GET",
    'options' => [
        'class' => 'row'
    ],
    'action' => url::current()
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
        <?php
        TActiveForm::end();
        ?>
     <ul class="nav nav-tabs">
					<li <?php
    if ($duration == '30') {
        ?> class="active"
						<?php
    }
    ?>><a
						href="<?=Url::to(['performance','duration' => '30','company_id' => $company_id])?>">Monthly</a>
					</li>
					<li <?php
    if ($duration == '90') {
        ?> class="active"
						<?php
    }
    ?>><a
						href="<?=Url::to(['performance','duration' => '90','company_id' => $company_id])?>">Quaterly</a>
					</li>
				</ul>
			</div>
			<div class="content-section">
    <?php
    Pjax::begin([
        "enablePushState" => false,
        "enableReplaceState" => false,
        'id' => 'project-pjax-grid'
    ]);
    ?>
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
                'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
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

            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],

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
                'header' => '<a> Hours</a>',
                'value' => function ($data) use ($duration) {
                    return $data->getTotalTime($duration);
                }
            ],
            [
                'header' => '<a>Paid</a>',
                'filter' => false,
                'value' => function ($data) use ($duration) {
                    return $data->getPaidInvoiceAmmountWithDates($duration);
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
                'header' => '<a>UnPaid (USD)</a>',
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
<?php

Pjax::end();
?>

				</div>
		</div>
	</div>
</div>


