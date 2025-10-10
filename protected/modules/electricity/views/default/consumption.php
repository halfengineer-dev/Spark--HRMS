<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\electricity\models\search\Reading */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Consumption');

?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php

echo Yii::t('app', 'Consumption Report');
?> </header>
		<div class="summary-index card-body">
			<ul class="nav nav-tabs">
				<li class="active"><a href="<?=Url::toRoute(['consumption'])?>">Daily
						Consumption</a></li>
				<li><a class="" href="<?=Url::toRoute(['weekly'])?>">Weekly
						Consumption</a></li>
				<li><a class="" href="<?=Url::toRoute(['monthly'])?>">Monthly
						Consumption</a></li>
				<li><a class="" href="<?=Url::toRoute(['yearly'])?>">Yearly
						Consumption</a></li>
			</ul>

			<div class="mb-20 mt-20">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'summary-daily-form',
            'method' => "GET",
            'options' => [
                'class' => 'row'
            ],
            'action' => Url::current()
        ]);

        ?>
			<div class="col-md-3">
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
        <?=Html::submitButton(Yii::t('app', 'Ok'), ['id' => 'daily-form-submit','class' => 'btn btn-success'])?>
    </div>

 <?php

TActiveForm::end();
?>


		</div>
			<div class="row">
				<div class="col-md-12">
					<strong>
						<p>Data of :  <?php

    echo isset($date) ? $date : date('Y-m-d');
    ?></p>
					</strong>
				</div>
			</div>
		<?php

echo TGridView::widget([
    'id' => 'summary-export-grid-view',
    'enableRowClick' => false,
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

