<?php
use app\base\TBaseDashBox;
use app\modules\company\models\Company;
use yii\helpers\Url;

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
	<div class="panel">
		<div class="panel-body">
<?php

echo TBaseDashBox::widget([
    'items' => [

        [
            'url' => Url::toRoute([
                '/company/profile/index'
            ]),

            'data' => Company::findActive()->count(),
            'header' => "Companies"
        ]
    ]
]);
?>
</div>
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
			<div class="col-md-6"></div>


			<div class="col-md-6"></div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
<?php

$searchModel = new \app\modules\company\models\search\Company();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->pagination->pageSize = 5;

echo $this->render('/company/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>