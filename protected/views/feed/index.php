<?php 
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Feed */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Feeds'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>
<div class="wrapper">
	<div class=" panel panel-info">
		<div class="panel-heading">

<?=  \app\components\PageHeader::widget(); ?>
</div>

		<div class="panel-body">   <?php // echo strtoupper(Yii::$app->controller->action->id); ?> 
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
	</div>
</div>