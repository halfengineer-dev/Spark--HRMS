<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\Feed;
use app\models\User;
use app\modules\logger\models\Log;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\Task;
use app\modules\workflow\models\Approval;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\Tabs;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use app\modules\pms\models\Project;
use app\modules\support\models\Ticket;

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
                '/user/index'
            ]),
            
            'data' => User::findActive()->count(),
            'header' => User::label(2),
        ],
        [
            'url' => Url::toRoute([
                '/pms/task/index'
            ]),
            
            'data' => Task::getMy()->count(),
            'header' => "Pending Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/pms/project/index'
            ]),
            
            'data' => Project::findActive()->count(),
            'header' => Project::label(2),
        ],
        [
            'url' => Url::toRoute([
                '/workflow/approval/index'
            ]),
            
            'data' => Approval::findActive(0)->count(),
            'header' => Approval::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/logger/log/index'
            ]),
            
            'data' => Log::find()->count(),
            'header' => Log::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/email-queue/index'
            ]),
            
            'data' => EmailQueue::findActive(0)->count(),
            'header' => EmailQueue::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/support/ticket'
            ]),
            
            'data' => Ticket::findActive(0)->count(),
            'header' => "Tickets"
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
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);
    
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
                'content' => $this->render('@app/modules/pms/views/release-sheet/_grid.php', [
                'dataProvider' => ReleaseSheet::getToday(),
                 'searchModel' => $searchModelProject
                ])
            ]
            
        
        ]
    ]);
    ?>


	</div>
</div>
		</div>


	
<div class=" panel ">
<div class="goal-index panel-heading">
	<header>Recent Activities</header>
</div>
	<div class=" panel-body ">
		<div class="col-md-6 admin-comments">
			<div class="activity-table">
				<ul class="list-group">
					<?php
    Pjax::begin([
        'id' => 'feed-list-view-project',     
        'enablePushState' => false,
        'enableReplaceState' => false
    ]);
    echo ListView::widget([
        'dataProvider' => Feed::getRecentFeeds( ),
        'layout' => "{summary}\n\n{items}",
        'itemView' => '//feed/_list'
    ]);
    Pjax::end();
    ?>	
				</ul>
			</div>
			<br /> <span><?=Html::a('Show More ... ', Url::toRoute('/feed/more'), ['class' => 'btn btn-success']);?></span>

		</div>

</div>
</div>
	</div>