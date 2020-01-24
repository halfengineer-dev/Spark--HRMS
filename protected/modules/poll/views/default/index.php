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
<div class="card">
	<div class="card-body">
	<div class="row state-overview">
		<?php if(User::isAdmin()){?>
		
			<div class="col-md-2">
				<a href="<?php echo Url::toRoute(['/poll/type/index']);?>">
				<section class="green ">
					<div class="symbol">
						<i class="fa fa-users"></i>
					</div>
					<div class="value white">
						<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php echo Type::find ()->count ();?></h3>
						<p><?php echo Type::label(2)?></p>
					</div>
				</section>
				</a>
			</div>

			<?php }?>
		
	
			<div class="col-md-2">
					<a href="<?php echo Url::toRoute(['/poll/post']);?>">
				<section class="green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php echo Post::find ()->count ();?></h3>
						<p><?php echo Post::label(2);?></p>
					</div>
				</section>
				</a>
			</div>

		
			<div class="col-md-2">
				 <a href="<?php echo Url::toRoute(['/poll/response']);?>">
				<section class="green">
					<div class="symbol green-color">
						<i class="fa fa-list"></i>
					</div>
					<div class="value gray">
						<h3 data-speed="3000" data-to="2345" data-from="0" class="timer"><?php echo Response::find ()->count ();?></h3>
						<p><?php echo Response::label(2);?></p>
					</div>
				</section>
				</a>
			</div>

		
	</div>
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

		<div class="card-body">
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

	<div class="card">
		<div class="card-body">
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

