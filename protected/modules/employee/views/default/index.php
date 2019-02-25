<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\notice\Notices;
use app\models\User;
use app\modules\employee\models\Profile;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<?=Notices::widget(); ?>

<div class="wrapper">
	<!--state overview start-->

	<div class="row state-overview">
		<?php if(User::isAdmin()){?>
		<a href="<?php echo Url::toRoute(['profile/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php echo Profile::find ()->count ();?></h3>
						<p>Employees</p>
					</div>
				</section>
			</div>

		</a>	<?php }?>
		
		<a href="<?php echo Url::toRoute(['massemailer/campaign']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php Profile::find ()->count ();?></h3>
						<p><?php echo Profile::label(2);?></p>
					</div>
				</section>
			</div>

		</a> <a
			href="<?php echo Url::toRoute(['massemailer/campaign-email']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php Profile::find ()->count ();?></h3>
						<p><?php echo Profile::label(2);?></p>
					</div>
				</section>
			</div>

		</a> <a
			href="<?php echo Url::toRoute(['massemailer/campaign-template']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php Profile::find ()->count ();?></h3>
						<p><?php echo Profile::label(2);?></p>
					</div>
				</section>
			</div>
		</a>
	</div>



	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="panel">

		<div class="panel-body">
			<div class="panel-heading">
				<span class="tools pull-right"> </span>
			</div>

			<div class="col-md-6">
						<?php
    $data = Profile::monthly();
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),
            
            'title' => [
                'text' => 'Monthly Sent Emails'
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
                    'name' => 'Emails',
                    'data' => array_values($data)
                ]
            
            ]
        ]
    ]);
    ?>
	</div>



<div class="col-md-6">
			<?php
$data = Profile::monthly();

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
                
                'data' => [
                    
                    [
                        'name' => 'Employees',
                        'color' => '#0096ff',
                        'y' => (int) $data,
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
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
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

