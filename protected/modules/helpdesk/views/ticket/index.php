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

		<div class="panel">
			<div class="panel-body">
		<?=  \app\components\PageHeader::widget(); ?>
		</div>
		</div>
		<div class=" panel ">

			<div class="ticket-index">


				<div class="panel-body">


					<div class="content-section clearfix">

	 </div>
				</div>
				<div class="panel panel-margin">
					<div class="panel-body">
						<div class="content-section clearfix">
							<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
					</div>
				</div>
			</div>

		</div>
	</div>

</div>