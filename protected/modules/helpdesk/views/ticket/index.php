<?php

use yii\helpers\Html;
use yii\jui\Tabs;
use yii\grid\GridView;
use app\modules\helpdesk\models\Ticket;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Ticket */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesks'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tickets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			
				<div
					class="ticket-index">

<?=  \app\components\PageHeader::widget(); ?>
<div class="panel-body">
			<div class="content-section clearfix">
				<?php
    $searchModel = new \app\modules\helpdesk\models\search\Ticket();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
 
     
    // $dataProvider->pagination = false;
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Created',
                'content' => $this->render('@app/modules/helpdesk/views/ticket/_grid.php', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
                ])
            ],
             [
                'label' => 'Closed',
                 'content' => $this->render('@app/modules/helpdesk/views/ticket/_grid.php', [
                 'dataProvider' => Ticket::getTicket(),
                 'searchModel' => $searchModel,
                ]) 
            ]  
        
        ]
    ]);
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

