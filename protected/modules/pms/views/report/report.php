<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use app\modules\pms\models\Project;
use miloschuman\highcharts\Highcharts;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Projects');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<header class="card-header head-border"> <?php echo Yii::t('app','Projects');?> </header>
			<div class="task-index card-body">

				<div class="mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'options'=>[
                'class'=>'row'
            ]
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
        
</div>
<?php

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Projects Report'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($projects)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Projects'
            ]
        ],
        'series' => [

            [
                'name' => 'New',
                'data' => array_values($projects)
            ],
            [
                'name' => 'InProgress',
                'data' => array_values($inprogressProjects)
            ],
            [
                'name' => 'Failed',
                'data' => array_values($failedProjects)
            ],
            [
                'name' => 'Completed',
                'data' => array_values($completedProjects)
            ]
        ]
    ]
]);

echo Tabs::widget([
    'items' => [
        [
            'label' => 'New Projects Created',
            'content' => $this->render('_grid', [
                'tab' => 1,
                'dataProvider' => Project::projectData($company_id, true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Running Late',
            'content' => $this->render('_grid', [
                'tab' => 2,
                'dataProvider' => Project::projectData($company_id, false, true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Running On Time',

            'content' => $this->render('_grid', [
                'tab' => 3,
                'dataProvider' => Project::projectData($company_id, false, false, true),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Projects Failed',

            'content' => $this->render('_grid', [
                'tab' => 4,
                'dataProvider' => Project::projectData($company_id, false, false, false, true),
                'searchModel' => $searchModel
            ])
        ]
    ],
    'options' => [
        'tag' => 'div'
    ],
    'itemOptions' => [
        'tag' => 'div'
    ],
    'headerOptions' => [
        'class' => 'my-class'
    ],
    'clientOptions' => [
        'collapsible' => false
    ]
]);
?>

			</div>

		</div>
	</div>

</div>