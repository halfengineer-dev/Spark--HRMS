<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\modules\poll\models\Type;
use app\modules\poll\models\Post;
use app\modules\poll\models\Response;
use app\models\User;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>


<div class="wrapper">
	<!--state overview start-->

	<div class="row state-overview">
		<?php if(User::isAdmin()){?>
		<a href="<?php echo Url::toRoute(['/poll/type/index']);?>">
			<div class="col-md-2">
				<section class="panel green ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php echo Type::find ()->count ();?></h3>
						<p><?php echo Type::label(2)?></p>
					</div>
				</section>
			</div>

		</a>	<?php }?>
		
		<a href="<?php echo Url::toRoute(['/poll/post']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php echo Post::find ()->count ();?></h3>
						<p><?php echo Post::label(2);?></p>
					</div>
				</section>
			</div>

		</a> <a href="<?php echo Url::toRoute(['/poll/response']);?>">
			<div class="col-md-2">
				<section class="panel green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php echo Response::find ()->count ();?></h3>
						<p><?php echo Response::label(2);?></p>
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

	<div class="panel">

		<div class="panel-body">
			<div class="panel-heading">
				<span class="tools pull-right"> </span>
			</div>

						<?php
    $data = Post::monthly();
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),
            
            'title' => [
                'text' => 'Monthly  '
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
                    'name' => 'Polls',
                    'data' => array_values($data)
                ]
            
            ]
        ]
    ]);
    ?>

		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
				<?php
    $searchModel = new \app\modules\poll\models\search\Post();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php
    
    echo $this->render('/post/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);
    
    ?>



	</div>

	</div>

</div>

