<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use miloschuman\highcharts\Highcharts;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qa'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Test Request');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<header class="card-header"> <?php

echo Yii::t('app', 'Test Request');
?> </header>
			<div class="task-index card-body">
				<div class="mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'options' => [
                'class' => 'row'
            ],
            'action' => Url::Current()
        ]);
        ?>

			<div class="col-sm-6">
						<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',

                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>

<?php

TActiveForm::end();
?>

</div>
			<?php

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Test Requests'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($pass)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of test Request'
            ]
        ],
        'series' => [

            [
                'name' => 'Fail',
                'data' => array_values($fail)
            ],

            [
                'name' => 'New',
                'data' => array_values($closed)
            ],
            [
                'name' => 'Pass',
                'data' => array_values($pass)
            ]
        ]
    ]
]);

?>
			</div>

		</div>
	</div>

</div>