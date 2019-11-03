<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reports'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Clients');
;
?>
<div class="wrapper">
	<div class=" panel ">
		<header class="panel-heading head-border"> <?php echo Yii::t('app','Clients');?> </header>
		<div class="panel-body">
			<div class=" row mb-20">
		 <?php
$form = TActiveForm::begin([
    'action' => [
        '/pms/report/client'
    ],
    'method' => "GET"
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
		
<?php TActiveForm::end(); ?>
        
</div>

<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Active Clients',
            'content' => $this->render('active-client', [
                'tab' => 1,
                'dataProvider' => Client::activeClients(false,$company_id),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Country-wise Client\'s Count',
            'content' => $this->render('country', [
                'tab' => 2,
                'dataProvider' =>  Client::countryCount($company_id)
            ])
        ],
        [
            'label' => 'Amount Spent Wise',
            'content' => $this->render('amount', [
                'tab' => 3,
                'dataProvider' => Client::amountCount($company_id),
                'searchModel' => $searchModel
            ])
        ]
    ],
    'options' => [
        'tag' => 'div'
    ],
    'itemOptions' => [
        'tag' => 'div'
    ],
    'headerOptions' => [
        'class' => 'my-class'
    ],
    'clientOptions' => [
        'collapsible' => false
    ]
]);
?>

		</div>
	</div>
</div>

