<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\notice\Notices;
use app\models\User;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Skill;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\modules\settings\models\Variable;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
	<!--state overview start-->

	<div class="row state-overview">
	<?php if(User::isAdmin()){?>
		<div class="col-md-3">
		<a href="<?php echo Url::toRoute(['profile/index']);?>">
		<div class="red dashboox widget-overview">
			<div class="value-view">
				<h3>
					<?php echo Profile::find ()->count ();?>	
				</h3>
			</div>
			<div class="content-view">
				Employees
				
			</div>

		</div>
		</a>
	</div>
	<?php }?>
	<div class="col-md-3">
		<a href="<?php echo Url::toRoute(['skill/index']);?>">
		<div class="bg-primary dashboox widget-overview">
			<div class="value-view">
				<h3>
					<?php echo Skill::find ()->count ();?>
				</h3>
			</div>
			<div class="content-view">
				Skills
			</div>

		</div>
		</a>
	</div>

<div class="col-md-3">
		<a href="<?php echo Url::toRoute(['/settings/variable/index']);?>">
		<div class="bg-primary dashboox widget-overview">
			<div class="value-view">
				<h3>
					<?php echo Variable::find ()->count ();?>
				</h3>
			</div>
			<div class="content-view">
				Settings
			</div>

		</div>
		</a>
	</div>
	

		
	</div>



	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="card">

		<div class="card-body">
			<div class="row">

			<div class="col-md-6">
						<?php
    $data = Profile::monthly();
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),

            'title' => [
                'text' => 'Monthly New Profiles'
            ],
            'chart' => [
                'type' => 'spline'
            ],
            'xAxis' => [
                'categories' => array_keys($data)
            ],
            'yAxis' => [
                'title' => [
                    'text' => 'Count'
                ]
            ],
            'series' => [
                [
                    'name' => 'Employee',
                    'data' => array_values($data)
                ]
            ]
        ]
    ]);
    ?>
	</div>



			<div class="col-md-6">
			<?php

$departmentArray = Profile::getChartData();
echo Highcharts::widget([
    'scripts' => [
        'highcharts-3d',
        'modules/exporting'
    ],

    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        'chart' => [
            'plotBackgroundColor' => null,
            'plotBorderWidth' => null,
            'plotShadow' => false,
            'type' => 'pie'
        ],
        'title' => [
            'text' => 'Statistics'
        ],
        'tooltip' => [
            'valueSuffix' => ''
        ],
        'plotOptions' => [
            'pie' => [
                'allowPointSelect' => true,
                'cursor' => 'pointer',
                'dataLabels' => [
                    'enabled' => true
                ],
                // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                'showInLegend' => true
            ]
        ],

        'htmlOptions' => [
            'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
        ],
        'series' => [
            [
                'name' => 'Total Count',
                'colorByPoint' => true,
                'data' => $departmentArray
            ]
        ]
    ]
]);
?>
</div>
					
							</div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="card">
		<div class="card-body">
				<?php
    $searchModel = new \app\modules\employee\models\search\Profile();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php

    echo $this->render('/profile/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>

</div>

