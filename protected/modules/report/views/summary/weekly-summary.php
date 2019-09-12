<?php
use app\components\TActiveForm;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Summary Report');

?>

<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<header class="panel-heading head-border"> <?php echo Yii::t('app','Summary Report');?> </header>
			<div class="task-index panel-body">
				<div class="row">
					<ul class="nav nav-tabs">
						<li><a href="<?php echo Url::toRoute(['index'])?>">Daily Summary</a></li>
						<li class="active"><a class=""
							href="<?php echo Url::toRoute(['weekly'])?>">Weekly Summary</a></li>
						<li><a class="" href="<?php echo Url::toRoute(['monthly'])?>">Monthly
								Summary</a></li>
						<li><a class="" href="<?php echo Url::toRoute(['yearly'])?>">Yearly
								Summary</a></li>
					</ul>
				</div>
				<div class="row mb-20 mt-20">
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
                    'value' => isset($date) ? $date : date('Y-m-d'),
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
 <?php TActiveForm::end(); ?>

		</div>
				<div class="row">
					<div class="col-md-12">
						<strong>
							<p>Data from  : <?php echo $week_start; ?> to : <?php echo $week_end; ?></p>
						</strong>
					</div>
				</div>
	<?php

echo GridView::widget([
    'id' => 'export-grid-view',
    'dataProvider' => new ArrayDataProvider([
        'allModels' => $items,
        'pagination' => [
            'pageSize' => 10
        ]
    ])
]);
?>

			</div>

		</div>

	</div>
</div>
