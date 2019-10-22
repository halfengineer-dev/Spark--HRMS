<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\finance\models\search\ChequeTemplate */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Cheque Templates'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="cheque-template-index">

<?=  \app\components\PageHeader::widget(); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="panel-body">
				<div class="content-section clearfix">
					<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
				</div>
			</div>
		</div>
	</div>

</div>

