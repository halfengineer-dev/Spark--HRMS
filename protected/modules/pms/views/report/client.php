<?php
use yii\jui\Tabs;
use yii\widgets\Pjax;
use app\modules\pms\models\Client;
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\company\models\Company;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
	<div class=" panel ">
	<header class="panel-heading head-border"> <?php echo Yii::t('app','Client');?> </header>
	<div class="panel-body">
			<div class=" row mb-20">
		 <?php
        $form = TActiveForm::begin([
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
                    'tab' =>1,
                    'dataProvider' => isset($company_id)?Client::activeClients(false,$company_id):Client::activeClients(),
                    'searchModel' => $searchModel
                ])
            ],
             [
                'label' => 'Country-wise Client\'s Count',
                'content' => $this->render('country', [
                    'tab' =>2,
                    'dataProvider' =>  isset($company_id)? Client::countryCount($company_id):Client::countryCount(),
                ])
            ], 
            [
                'label' => 'Amount Spent Wise',
                'content' => $this->render('amount', [
                    'tab' =>3,
                    'dataProvider' => $dataProvider,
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
	
