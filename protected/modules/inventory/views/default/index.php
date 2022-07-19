<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TDashBox;
use app\models\User;
use app\modules\inventory\models\Item;
use yii\helpers\Url;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>


<div class="wrapper">
	<!--state overview start-->
<div class="card">
	<div class="card-body pb-0">

<?php
echo TDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/inventory/item'
            ]),
            'data' => Item::findActive(Item::STATE_LOW)->count(),
            'header' => 'Low Inventory',
            'visible' => User::isAdmin()
        ]
    ]
]);
?>
</div>
	</div>
	<div class="card">
		<div class="card-body">
			Welcome <strong> <?=Yii::$app->user->identity->full_name;?> </strong>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
            <?php
            $searchModel = new \app\modules\inventory\models\search\Item();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            echo $this->render('/item/_grid', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel
            ]);
            ?>
		</div>
	</div>
</div>