<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Work Summary'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Work Summary');

?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php

echo Yii::t('app', 'Work Summary');
?> </header>
		<div class="task-index card-body">
			<ul class="nav nav-tabs">

				<li class="active"><a href="<?php
    echo Url::toRoute([
        'work'
    ])?>">All</a></li>
			</ul>

			<div class="mb-20 mt-20">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'daily-form',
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
		<?php

echo TGridView::widget([
    'id' => 'export-grid-view',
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


