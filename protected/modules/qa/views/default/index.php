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

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
	<div class="panel">
		<div class="panel-body pb-0">  
     
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/qa/request/index'
            ]),

            'data' => Request::find()->count(),
            'header' => Request::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/request/my'
            ]),
            'data' => Request::getMy()->count(),
            'header' => "My" . Request::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/qa/request/pending'
            ]),
            'data' => Request::getPendingRequest()->count(),
            'header' => "Pending" . Request::label(2)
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

	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="panel">

	<?php
if (User::isAdmin()) {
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
}
?>
	

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
				<?php
    $searchModel = new \app\modules\qa\models\search\Request();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php

    echo $this->render('/request/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>

</div>

