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
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\Tabs;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use app\modules\helpdesk\models\Ticket;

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
                '/pms/task/index'
            ]),
            
            'data' => Task::getMy()->count(),
            'header' => "Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/helpdesk/ticket'
            ]),
            
            'data' => Ticket::findActive(0)->count(),
            'header' => "Tickets"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/leave-request'
            ]),
            
            'data' => LeaveRequest::find()->where(['state_id'=> LeaveRequest::STATE_PENDING])->count(),
            'header' => "Leave Requests"
        ]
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
		<div class=" panel ">
			<div class="goal-index">
				<header><?php echo "Developer panel"?></header>
			</div>
		</div>
		<div class="panel-body">
			<div class="content-section clearfix">
				<?php
    $searchModel = new \app\modules\helpdesk\models\search\Ticket();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Tickets',
                'content' => $this->render('@app/modules/helpdesk/views/ticket/_grid.php', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
                ])
            ],
           
        ]
    ]);
    ?>
	
<div class=" panel ">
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
        'dataProvider' => Feed::getRecentFeeds(),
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
		</div>
	</div>

</div>

