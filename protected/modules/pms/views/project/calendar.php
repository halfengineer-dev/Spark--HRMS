<?php
use yii2fullcalendar\yii2fullcalendar;
use yii\helpers\Url;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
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

			<div class="project-index">

<?=  \app\components\PageHeader::widget(); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			 <?php
    
    echo yii2fullcalendar::widget([
        'events' => $events,
        'options' => [
            'lang' => 'eng',
            'ajaxEvents' => Url::to([
                '/calendar/json'
            ]),
            'eventClick' => new JsExpression("function(calEvent, jsEvent, view) {
 window.location.href = calEvent.url;
}")
        ]
    ]);
    ?>
</div>
			</div>
		</div>
	</div>

</div>

