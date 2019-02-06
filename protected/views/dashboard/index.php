<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\controllers\DashboardController;
use app\models\Project;
use app\models\Task;
use app\models\User;
use app\models\search\User as UserSearch;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use yii\bootstrap\Html;
use app\models\Message;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<div class="wrapper">
	<!--state overview start-->
	<div class="row state-overview">
		<a href="<?php echo Url::toRoute(['user/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel g-border ">
					<div class="symbol">
						<span class="bg-green"><i class="fa fa-users"></i></span>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="320" data-from="0" class="timer"><?php 	echo User::find ()->count ();?></h1>
						<p>Users</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['project/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel r-border ">
					<div class="symbol">
						<span class="orangered"><i class="fa fa-file"></i></span>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="123" data-from="0" class="timer"><?php 	echo Project::find ()->count ();?></h1>
						<p>Projects</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['task/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel r-border ">
					<div class="symbol">
						<span class="green"><i class="fa fa-tasks"></i></span>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="123" data-from="0" class="timer"><?php 	echo Task::find ()->count ();?></h1>
						<p>Tasks</p>
					</div>
				</section>
			</div>
		</a>
		<a href="<?php echo Url::toRoute(['message/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel r-border ">
					<div class="symbol">
						<span class="blue"><i class="fa fa-envelope"></i></span>
					</div>
					<div class="value white">
						<h1 data-speed="10" data-to="123" data-from="0" class="timer"><?php 	echo Message::find ()->count ();?></h1>
						<p>Message</p>
					</div>
				</section>
			</div>
		</a>

	</div>
<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('success')?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('error')?>
</div>
<?php endif; ?>


	<div class="panel">
		<div class="panel-body">
			Welcome <strong class="text-success">
         <?php
        
        echo Yii::$app->user->identity->full_name;
        ?></strong>
        
<?= Html::a('Add Default Data' , ['default-data' ],['class' =>  'btn btn-primary pull-right']);?>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6">

			<div class="panel panel-info">
				<div class="panel-heading">
					<h4>Monthly Projects</h4>
				</div>
				<div class="panel-body">
					<div class="panel-heading">
						<span class="tools pull-right"> </span>
					</div>
	<?php
$data = Project::MonthlyProjects();

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        
        'title' => [
            'text' => null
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
                'name' => 'Projects',
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>
	</div>
			</div>

		</div>

		<div class="col-md-6">

			<div class="panel panel-info">
				<div class="panel-heading">
					<h4>Statistics</h4>
				</div>
				<div class="panel-body">
	<?php
$data = DashboardController::MonthlySignups();

?>
					<?php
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
                'text' => null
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
                    
                    'data' => [
                        
                        [
                            'name' => 'Inactive User',
                            'color' => '#F18D05',
                            'y' => (int) User::findActive(0)->count(),
                            'sliced' => true,
                            'selected' => true
                        ],
                        
                        [
                            'name' => 'Active User',
                            'color' => '#1FAE66',
                            'y' => (int) User::findActive()->count(),
                            'sliced' => true,
                            'selected' => true
                        ]
                    ]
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
	<div class="panel panel-info">
		<div class="panel-heading">
			<h4>Users</h4>
		</div>
		<div class="panel-body">
				<?php
    $searchModel = new UserSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    $dataProvider->pagination->pageSize = 5;
    ?>
				<?php
    
    echo $this->render('//user/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);
    
    ?>



	</div>

	</div>

</div>
