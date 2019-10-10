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
	<div class="user-index">

		<div class="panel">
			<div class="panel-body">
				<div class="page-head">
					<h1 class="pull-left"><?php echo Yii::t('app','Helpdesk');?> </h1>
				</div>
				<div class="text-right">
				<?php echo Html::a('',Url::toRoute(['select']),['class'=>'fa fa-plus btn-warning btn mb-20','id'=>"bulk_delete_session-grid"])?></div>
			</div>
		</div>
		<div class=" panel ">

			<div class="ticket-index">


				<div class="panel-body">


					<div class="content-section clearfix">
				<?php
    $this->context->startPanel();
    $this->context->addPanelUrl('Tickets', Url::toRoute([
        'ticket/index'
    ]));
    $this->context->addPanelUrl('Permissions', Url::toRoute([
        'permission/index'
    ]));
    $this->context->endPanel();

    ?>
	 </div>
				</div>
				<div class="panel panel-margin">
					<div class="panel-body">
						<div class="content-section clearfix">
							<header class="panel-heading head-border">   <?php //echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<?php //echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
					</div>
				</div>
			</div>

		</div>
	</div>

</div>