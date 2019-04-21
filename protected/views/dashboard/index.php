<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\Log;
use app\models\User;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<?=Notices::widget(); ?>
<?=Workflow::widget(); ?>

<div class="wrapper">
	<!--state overview start-->

	<div class="row state-overview">
		<a href="<?php echo Url::toRoute(['/pms/project/index']);?>">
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
		</a> <a href="<?php echo Url::toRoute(['/pms/task/index']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php
    echo Task::find()->where([
        'in',
        'state_id',
        [
            Task::STATE_ASSIGNED,
            Task::STATE_INPROGRESS
        ]
    ])->count();
    ?></h3>
						<p><?php echo "Pending Tasks";?> </p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['/qa/request/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-check"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php

    echo Request::find()->count();
    ?></h3>
						<p><?php 	echo Request::label(2);?></p>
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
						<p><?php echo Log::label(2);?></p>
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

    echo $this->render('//user/_ajax-grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>

</div>

