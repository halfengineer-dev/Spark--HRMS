<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\ProjectStatus */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
use app\components\TGridView;
use app\models\User;
use app\modules\finance\models\Currency;
use yii\widgets\Pjax;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="project-status-index">
			<?=  \app\components\PageHeader::widget(["title"=> "Project Status"]); ?>
			 </div>
	</div>
	<div class="card">

		<div class="content-section clearfix">
			<header class="card-header head-border"> Performance during last 30
				days </header>

			<div class="card-body">
		<?php Pjax::begin(['id'=>'project-status-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [

            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'created_by_id',
                'value' => 'createdBy.department'
            ],

            [
                'header' => '<a>totalTime</a>',
                'filter' => false,
                'value' => function ($data) {
                    return floor($data->totalTime / 3600);
                }
            ],
            [
                'header' => '<a>Share</a>',
                'filter' => false,
                'value' => function ($data) use ($rate) {
                    return floor($data->totalTime * $rate / 3600);
                }
            ],
            [
                'header' => '<a>Cost</a>',
                'filter' => false,
                'value' => function ($data) use ($rate) {
                    $ctc = $data->createdBy->getEmployeePackages()
                        ->active()
                        ->one()->ctc;
                    $ctc = (float) $ctc / (22 * 8);
                    $salary = $rate * $data->totalTime / 3600;
                    return Currency::getExchangedWithCurrencyTypes($salary, 'INR');
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : "{view} {update}",
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>

