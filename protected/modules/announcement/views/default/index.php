<?php
use app\base\TBaseDashBox;
use app\modules\company\models\Company;
use yii\helpers\Url;
use app\modules\announcement\models\Post;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Events'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
;
?>

<div class="wrapper">
	<div class="card">
		<div class="card-body">
<?php

echo TBaseDashBox::widget([
    'items' => [

        [
            'url' => Url::toRoute([
                '/announcement/post/index'
            ]),

            'data' => Post::findActive()->count(),
            'header' => Post::label(2)
        ]
    ]
]);
?>
</div>
	</div>

	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="clearfix"></div>

	<div class="card">
		<div class="card-body">
<?php

$searchModel = new \app\modules\announcement\models\search\Post();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->pagination->pageSize = 5;

echo $this->render('/post/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>