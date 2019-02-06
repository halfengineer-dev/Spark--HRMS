<?php
use app\components\TGridView;
use app\models\Project;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\ProjectInvoice $searchModel
 */
$model = Project::find()->where([
    'id' => $id
])->one();
if (! empty($model)) {
    
    ?>
<div class="row">
	<div class="col-md-12">

		<a href="<?php //echo Url::toRoute(['project-milestone/index']);?>">
			<div class="col-lg-2 col-sm-6">
				<section class="panel bg-orange">
					<div class="symbol ">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?= $model->getPaidInvoice();?></h1>
						<p>Paid</p>
					</div>
				</section>
			</div>
		</a> <a
			href="<?php //echo Url::toRoute(['project-milestone/index']);?>">
			<div class="col-lg-2 col-sm-6">
				<section class="panel bg-orange">
					<div class="symbol ">
						<i class="fa fa-file"></i>
					</div>
					<div class="value white">
						<h1 data-speed="1000" data-to="432" data-from="0" class="timer"><?= $model->getPendingInvoice();?></h1>
						<p>Pending</p>
					</div>
				</section>
			</div>
		</a>
	</div>
</div>
<?php }?>
<?php Pjax::begin(); ?>
<?php
if (! empty($menu) && ($model->created_by_id == Yii::$app->user->id))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>
<div class="row">
	<div class="col-md-12">
    <?php
    
    echo TGridView::widget([
        'id' => 'project-invoice-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            
            'id',
            'amount',
            [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('currency_id');
                }
            ],
            /* 'gst',*/
            'invoiced_on:datetime',
            /* 'paid_on:date',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            'created_on:datetime',
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
    </div>
</div>
<?php Pjax::end(); ?>

