<?php
/**
 *
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\models\Feed;
use app\models\Message;
use app\models\ProjectInvitation;
use app\models\ProjectTeam;
use app\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')

];

?>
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

<div class="wrapper">

	<!-- new html starts -->

	<div class="row state-overview state-alt">
		<a href="<?php echo Url::toRoute(['project/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel y-border">
					<div class="symbol ">
						<span class="bg-warning"><i class="fa fa-legal"></i></span>
					</div>
					<div class="value">
						<h1><?= ProjectTeam::my ('user_id')->count ();?></h1>
						<p>Projects</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['task/pending']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel g-border">
					<div class="symbol">
						<span class="bg-success"><i class="fa fa-tag"></i></span>
					</div>
					<div class="value ">
						<h1 class=""><?= Task::pendingTasks()->count();?></h1>
						<p>Pending Tasks</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['message/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel b-border">
					<div class="symbol ">
						<span class="bg-info"><i class="fa fa-eye"></i></span>
					</div>
					<div class="value ">
						<h1 class=""><?= Message::myMessage()->count ();?></h1>
						<p>New Messages</p>
					</div>
				</section>
			</div>
		</a> <a
			href="<?php echo Url::toRoute(['project-invitation/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel p-border">
					<div class="symbol ">
						<span class="bg-purple"><i class="fa fa-envelope-o"></i></span>
					</div>
					<div class="value ">
						<h1 class=""><?= ProjectInvitation::PendingInvitations();?></h1>
						<p>Pending Invitations</p>
					</div>
				</section>
			</div>
		</a>
	</div>
	</div>
	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
         <?php
        echo Yii::$app->user->identity->full_name;
        ?></strong>
		</div>
	</div>
<div class="tabs widget panel">
 <div class="panel-body">
	<div class="row">
			<div class="col-md-6">
				<div class="tabs widget panel panel-info">
				  <div class="panel-heading">
					<h5> <i class="fa fa-rocket"></i><span> Recent Activities </span>
					</h5>
					</div>
					 <div class="panel-body">
						<div class="activity-table">
                                <?php
                                Pjax::begin(['id'=>'feed-list-view-feed-list']);
                                echo ListView::widget([
                                    'dataProvider' => Feed::getRecentFeeds(null, true),
                                    'layout' => "\n{items}\n",
                                    'itemView' => '//feed/_list'
                                ]);
                                Pjax::end();
                                ?>
							</div>	
						<br/>
						<span><?=Html::a('Show More ... ', Url::toRoute('/feed/more'), ['class' => 'btn btn-success']);?></span>
			</div>
   </div>
</div>
			<div class="col-md-6">

				<div class="panel panel-info">
					<div class="panel-heading">
						<h5>Monthly Projects</h5>
					</div>
					<div class="panel-body">
						<div class="panel-heading">
							<span class="tools pull-right"> </span>
						</div>
	<?php
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        
        'title' => [
            'text' => null
        ],
        'chart' => [
            'type' => 'column'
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
			
</div>
	</div>
	<div class="clearfix"></div>
</div>