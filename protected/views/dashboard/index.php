<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use Codeception\Util\Template;
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\User;
use app\modules\emailreader\models\Email;
use app\modules\emailreader\models\Rule;
use app\modules\massemailer\models\Campaign;
use app\modules\pms\models\Project;
use yii\helpers\Url;
use app\modules\pms\models\Task;
use app\modules\pms\models\Invoice;
use app\models\File;
use app\models\Log;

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
		<a href="<?php echo Url::toRoute(['project/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php 	echo Project::find ()->count ();?></h3>
						<p><?php 	echo Project::label(2);?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['emailreader/email/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol ">
						<i class="fa fa-envelope"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="432" data-from="0" class="timer"><?php 	echo Email::find ()->count ();?></h3>
						<p><?php 	echo Email::label(2);?></p>
					</div>
				</section>
			</div>
		</a> <a
			href="<?php echo Url::toRoute(['massemailer/campaign/index']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol purple-color">
						<i class="fa fa-tasks"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="1000" data-to="123" data-from="0" class="timer"><?php 	echo Campaign::findActive()->count ();?></h3>
						<p><?php 	echo Campaign::label(2)?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['interview/index']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php 	echo Task::find ()->count ();?></h3>
						<p><?php 	echo Task::label(2);?> </p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['Project/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php
    
    echo Project::find()->where([
        'state_id' => Project::STATE_DEV
    ])->count();
    ?></h3>
						<p><?php 	echo "New Project";?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['emailreader/email/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol ">
						<i class="fa fa-envelope"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="432" data-from="0" class="timer"><?php
    
    echo Email::find()->andWhere([
        'or',
        [
            'seen' => null
        ],
        [
            'answered' => null
        ]
    ])->count();
    ?></h3>
						<p><?php echo "Unread Email";?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['pms/task/index']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php
    echo Task::find()->where([
        'state_id' => Task::STATE_INPROGRESS
    ])->count();
    ?></h3>
						<p><?php echo "Scheduled Interviews";?> </p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['emailreader/rule/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php
    
    echo Rule::findActive()->count();
    ?></h3>
						<p><?php 	echo "Rules";?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['/test/request/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-check"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php
    
    echo File::find()->count();
    ?></h3>
						<p><?php 	echo "Pending Verification";?></p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['template/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-copy"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php 	echo Log::find ()->count ();?></h3>
						<p><?php 	echo Log::label(2);?></p>
					</div>
				</section>
			</div>
		</a> 
		<?php if(User::isAdmin()){?>
		<a href="<?php echo Url::toRoute(['email-queue/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-envelope"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php
    
    echo EmailQueue::find()->count();
    ?></h3>
						<p><?php 	echo EmailQueue::label(2);?></p>
					</div>
				</section>
			</div>
		</a> 
		<?php }?>
		<a href="<?php echo Url::toRoute(['/pms/invoice/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-envelope"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php 	echo Invoice::findActive ()->count();?></h3>
						<p><?php 	echo Invoice::label(2);?></p>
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

	<div class="clearfix"></div>
	<div class="panel">
		<div class="panel-body">
				<?php
    $searchModel = new \app\models\search\User();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);
    $dataProvider->pagination = false;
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

