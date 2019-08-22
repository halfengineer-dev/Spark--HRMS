<?php
use app\components\TActiveForm;
use yii\jui\Tabs;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\jui\DatePicker;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
/*
 * $this->params['breadcrumbs'][] = [
 * 'label' => Yii::t('app', 'Helpdesk'),
 * 'url' => [
 * '/helpdesk'
 * ]
 * ];
 * $this->params['breadcrumbs'][] = [
 * 'label' => Yii::t('app', 'Report'),
 * 'url' => [
 * 'index'
 * ]
 * ];
 * $this->params['breadcrumbs'][] = Yii::t('app', 'Ticket');
 */
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Summary Report');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="row">
						<ul class="nav nav-tabs">
									<li class="active"><a 
										href="<?php echo Url::toRoute(['index'])?>">Daily
											Summary</a></li>
									<li ><a class=""
										href="<?php echo Url::toRoute(['weekly'])?>">Weekly
											Summary</a></li>
									<li><a class=""
										href="<?php echo Url::toRoute(['monthly'])?>">Monthly
											Summary</a></li>
									<li><a class=""
										href="<?php echo Url::toRoute(['yearly'])?>">Yearly
											Summary</a></li>
								</ul>
				</div>
				<div class="content-section clearfix"></div>
				
				</div>
<div class="panel">
	<div class="panel-body">

						<div class="row">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'daily-form',
            'method' => "GET"
        ]);

        ?>
			<div class="col-md-4">

<?php
echo DatePicker::widget([
    'name' => 'date',
    'value' => $date,
    'dateFormat' => 'yyyy-MM-dd',
    'options' => [
        'autoclose' => true,
        'minViewMode' => '1'
    ],
    'clientOptions' => [
        'maxDate' => 'yyyy-MM-dd',
        'changeYear' => true,
        'changeMonth' => true
    ]
]);
?>
</div>

			<div class="col-md-1">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'daily-form-submit','class' =>  'btn btn-success' ]) ?>
    </div>
    <div class="col-md-3"><strong> <p class="mt-5">Data of :  <?php echo isset($date)?$date: date('Y-m-d'); ?></p> </strong></div>
 <?php TActiveForm::end(); ?>


		</div>
<?php

echo GridView::widget([
    'id' => 'export-grid-view',
    'dataProvider' => new ArrayDataProvider([
        'allModels' => $items
    ])
]);
?>

				</div>
</div>


			</div>
		</div>
	</div>
