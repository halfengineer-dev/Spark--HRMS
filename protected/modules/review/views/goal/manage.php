<?php
use app\modules\review\models\Goal;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews Panel'),
    'url' => [
        '/review'
    ]
];

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class="goal-index">
				<?=  \app\components\PageHeader::widget(['title' =>'Review Panel']); ?>
			</div>
		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
			
<?php
$searchModel = new \app\modules\review\models\search\Feedback();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$searchModelMy = new \app\modules\review\models\search\My();
$dataProviderMy = $searchModelMy->search(Yii::$app->request->queryParams);

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Pending Reviews',
            'content' => $this->render('/goal/_grid', [
            'dataProvider' => Goal::getPendingReviews() ,
             'searchModel' => new \app\modules\review\models\search\Goal()
            ])
        ],
        [
            'label' => 'Completed Reviews',
            'content' => $this->render('/goal/_grid', [
                'dataProvider' => Goal::getCompleteReviews(),
                'searchModel' => new \app\modules\review\models\search\Goal()
            ])
        ],
        [
            'label' => 'Pending Goals',
            'content' => 'gdgagag',
            'content' => $this->render('/goal/_grid', [
                'dataProvider' => Goal::getPendingGoals(),
                'searchModel' => new \app\modules\review\models\search\Goal()
            ])
        ],
        [
            'label' => 'Feedbacks',
            'content' => $this->render('/feedback/_grid', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Self Feedback',
            'content' => $this->render('/my/_grid', [
                'dataProvider' => $dataProviderMy,
                'searchModel' => $searchModelMy
            ])
        ]

    ],
    'options' => [
        'tag' => 'div'
    ],
    'itemOptions' => [
        'tag' => 'div'
    ],
    'headerOptions' => [
        'class' => 'my-class'
    ],
    'clientOptions' => [
        'collapsible' => false
    ]
]);
?>
</div>
			</div>
		</div>
	</div>

</div>

