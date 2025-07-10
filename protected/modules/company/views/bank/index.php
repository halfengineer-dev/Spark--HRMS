<?php
use app\modules\scheduler\widgets\WaitButton;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\company\models\search\Bank */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        '/company'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Banks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="bank-index">
				<?=  \app\components\PageHeader::widget(); ?>
			</div>

	</div>
	<div class="card">
		<div class="card-body">
		<?php echo WaitButton::widget(['label'=> 'Start Sync','cmd'=>'/finance/bank/sync-all -f'])?>
		</div>
	</div>
	<div class="card">
		<header class="card-header"> 
			  <?php echo strtoupper(Yii::$app->controller->action->id); ?> 
			</header>
		<div class="card-body">
			<div class="content-section clearfix">
				
					<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
				</div>
		</div>
	</div>
</div>

