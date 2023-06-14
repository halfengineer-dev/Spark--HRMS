<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\models\User;
use app\modules\qa\models\Issue;
use app\modules\qa\models\Request;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TDashboard;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
	<div class="card">
		<div class="card-body pb-0">  
     
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/qa/request/my'
            ]),
            'data' => Request::getMy()->count(),
            'header' => "My " . Request::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/request/pending'
            ]),
            'data' => Request::getPendingRequest()->count(),
            'header' => "Pending " . Request::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/issue/index'
            ]),
            'data' => Issue::getPendingIssues()->count(),
            'header' => "Pending Issues"
        ]
    ]
]);
?>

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

	<?php
$data = Request::monthly();
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Monthly Request'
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
                'name' => 'Request',
                'data' => array_values($data)
            ]
        ]
    ]
]);

?>
	

	</div>
	<div class="clearfix"></div>

	<div class="card">
		<div class="card-body">
 <?php
echo TDashboard::widget([
    'items' => [
        [
            'label' => 'Recent Activities',
            'url' => Url::toRoute([
                '/feed/module',
                'id' => $this->context->module->id
            ])
        ]
    ]
]);
?>

      </div>
	</div>
</div>