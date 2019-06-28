<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\components\notice\Notices;
use app\models\Feed;
use app\modules\asset\models\Device;
use app\modules\attendance\models\LeaveRequest;
use app\modules\pms\models\Task;
use app\modules\support\models\Ticket;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\Tabs;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use app\modules\pms\models\Client;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Invoice;
use app\models\User;
use app\modules\pms\models\ReleaseSheet;
use app\modules\qa\models\Request;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<?=Notices::widget(); ?>
<?=Workflow::widget(); ?>

<div class="wrapper">


<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/pms/client/index'
            ]),
            
            'data' => Client::find()->count(),
            'header' => "Clients"
        ],
        [
            'url' => Url::toRoute([
                '/pms/milestone/index'
            ]),
            
            'data' => Milestone::find()->count(),
            'header' => "Milestones"
        ],
        [
            'url' => Url::toRoute([
                '/pms/invoice/index'
            ]),
            
            'data' => Invoice::find()->where(['state_id'=> Invoice::STATE_SUBMITTED])->count(),
            'header' => "Total Invoices"
        ],
        [
            'url' => Url::toRoute([
                '/qa/request'
            ]),
            
            'data' => Request::getTestingCount(),
            'header' => "Test Requests"
        ],
    ]
]);

?>

	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="clearfix"></div>

	<div class="panel">
			<div class="goal-index panel-heading">
				<header><?php echo "Developer panel"?></header>
			</div>
		<div class="panel-body">
			<div class="content-section clearfix">
				<?php
    $searchModel = new \app\modules\pms\models\search\Project();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    
    $searchModelProject = new \app\modules\pms\models\search\ReleaseSheet();
    $dataProviderProject = $searchModelProject->search(Yii::$app->request->queryParams, true);
    
    // $dataProvider->pagination = false;
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Projects',
                'content' => $this->render('@app/modules/pms/views/project/_grid.php', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
                ])
            ],
            [
            'label' => 'Todays Release Sheet',
            'content' => $this->render('@app/modules/pms/views/release-sheet/_today.php', [
            'dataProvider' => ReleaseSheet::getToday(),
            'searchModel' => $searchModelProject
            ])
            ],
            [
            'label' => 'Recent Activities',
            'content' => $this->render('feeds.php', [
            'dataProvider' => Feed::getRecentFeeds( ),
            ])
            ]
        ]
    ]);
    ?>


			</div>
		</div>
	</div>

</div>

