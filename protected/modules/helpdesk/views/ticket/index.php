<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Ticket */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Ticket'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="ticket-index">

		<div class="card">
	
		<?=  \app\components\PageHeader::widget(); ?>
	
		</div>
		<div class="card">

			<div class="ticket-index">
			<header class="card-header head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
					<div class="card-body">
						<div class="content-section clearfix">
							
							<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
						</div>
					</div>
				
			</div>

		</div>
	</div>

</div>