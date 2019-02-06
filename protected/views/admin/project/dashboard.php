<?php
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\components\TGridView;
use app\models\User;
use app\models\Page;
use app\models\LoginHistory;
use app\models\Task;
use app\models\ProjectInvoice;

/**
 *
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<div class="wrapper">
	<div class="col-md-6">
		<div class="panel">
			<div class="panel-body">

				<div class="panel-heading">
					<p>Recent Feed</p>
					<span class="tools pull-right"> </span>
				</div>
				<div class="col-md-12">
				
	<?php Pjax::begin(['id'=>'feed-pjax-grid']); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'feed-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            
            'id',
            'title'
        ]
    ]);
    ?>
<?php Pjax::end(); ?>	
			</div>

				<!-- <div class="col-md-6"></div> -->
			</div>
		</div>
	</div>

	<div class="row state-overview">
		<a href="<?php echo Url::toRoute(['task/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel ">
					<div class="symbol ">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="123" data-from="0" class="timer"><?php 	echo Task::find ()->count ();?></h1>
						<p>Total Task</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['task/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="320" data-from="0" class="timer"><?php 	echo User::find ()->where(['<','state_id',Task::STATE_UNDERREVIEW])->count ();?></h1>
						<p>Open Task</p>
					</div>
				</section>
			</div>
		</a> <a href="<?php echo Url::toRoute(['project-invoice/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel ">
					<div class="symbol ">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?php 	echo ProjectInvoice::find ()->count ();?></h1>
						<p>Invoices</p>
					</div>
				</section>
			</div>
		</a>
		<a href="<?php echo Url::toRoute(['page/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel ">
					<div class="symbol ">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?php 	echo ProjectInvoice::find ()->count ();?></h1>
						<p>Time Left</p>
					</div>
				</section>
			</div>
		</a>
	</div>
</div>