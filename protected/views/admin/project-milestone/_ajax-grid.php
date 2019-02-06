<?php
use app\components\TGridView;
use app\models\Project;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\User;
use app\models\ProjectRole;
use yii\helpers\Url;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\ProjectMilestone $searchModel
 */
$model = Project::find()->where([
    'id' => $id
])->one();
if (! empty($model)) {
    
    ?>
<div class="row">
 <div class="col-md-12">

<a href="<?php echo Url::toRoute(['project-milestone/index']);?>">
	<div class="col-lg-2 col-sm-6">
		<section class="panel bg-orange">
			<div class="symbol ">
				<i class="fa fa-money"></i>
			</div>
			<div class="value white">
				<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?= $model->getCompletedMilestone();?></h1>
				<p>Completed</p>
			</div>
		</section>
	</div>
</a>
<a href="<?php echo Url::toRoute(['project-milestone/index']);?>">
	<div class="col-lg-2 col-sm-6">
		<section class="panel bg-orange">
			<div class="symbol ">
				<i class="fa fa-money"></i>
			</div>
			<div class="value white">
				<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?= $model->getPendingMilestone();?></h1>
				<p>Pending</p>
			</div>
		</section>
	</div>
</a>
</div>
</div>

<?php }?>
<div class="padding-top">
<?php Pjax::begin(); ?>
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);

?>
<div class="row">
 <div class="col-md-12">
    <?php
    
    echo TGridView::widget([
        'id' => 'project-milestone-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('currency_id');
                },
                'visible' => function ($data) {
                    return ($data->created_by_id == Yii::$app->user->id);
                }
            ],
            [
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->amount;
                },
                'visible' => function ($data) {
                    return ($data->created_by_id == Yii::$app->user->id);
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            
            'planned_start_date:date',
            'planned_end_date:date',
            
            'created_on:datetime',
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view}{update}{delete}',
                'visibleButtons' => [
                    'view' => function () {
                        return User::isUser();
                    },
                    'update' => function () {
                    return User::isUser();
                    },
                    'delete' => function () {
                        return User::isAdmin();
                    }
                
                ]
            ]
        ]
    ]);
    ?>
    </div>
</div>	
<?php Pjax::end(); ?>
</div>
