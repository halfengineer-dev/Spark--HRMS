<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\Interview;
use app\models\Project;
use app\models\Template;
use app\models\User;
use app\models\Vacancy;
use app\models\Verification;
use app\modules\emailreader\models\Email;
use app\modules\emailreader\models\Rule;
use app\modules\massemailer\models\Campaign;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
<?=Notices::widget(); ?>

	<!--state overview start-->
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

			<div class="row">
						<?php
	$Projects = Project::monthly();
	$emails = Email::monthly();
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),
            
            'title' => [
                'text' => 'Monthly Project and Emails'
            ],
            'chart' => [
                'type' => 'spline'
            ],
            'xAxis' => [
                'categories' => array_keys($Projects)
            ],
            'yAxis' => [
                'title' => [
                    'text' => 'Count'
                ]
            ],
            'series' => [
                [
                    'name' => 'Projects',
                    'data' => array_values($Projects),
                    //'color' => '#21cb75'
                ],
                [
                    'name' => 'Emails',
                    'data' => array_values($emails),
                    //'color' => '#21cb75'
                ]
            ]
        ]
    ]);
    ?>
	</div>

			<div class="row">
						<?php
    $all = Interview::monthly();
    $data = Interview::monthly(Interview::STATE_COMPLETED);
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),
            
            'title' => [
                'text' => 'Monthly Interviews'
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
                    'name' => 'All',
                    'data' => array_values($all),
                    //'color' => '#21cb75'
                ],
                [
                    'name' => 'Completed',
                    'data' => array_values($data),
                   // 'color' => '#21cb75'
                ]
            
            ]
        ]
    ]);
    ?>
	</div>
		</div>

	</div>
	<div class="clearfix"></div>
	
</div>

