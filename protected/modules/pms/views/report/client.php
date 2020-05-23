<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;
use yii\helpers\Url;
use app\base\TDashboard;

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
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Clients');?> </header>
		<div class="card-body">
			<div class="mb-20">
		 <?php
$form = TActiveForm::begin([
    'action' => [
        '/pms/report/client'
    ],
    'method' => "GET",
    'options' => [
        'class' => 'row'
    ]
]);
?>

		<div class="col-sm-4">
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
        $this->context->startPanel();
        $this->context->addPanelUrl('Active Clients', Url::toRoute([
            '/pms/client/active',
            'company_id' => $company_id
        ]));
        $this->context->addPanelUrl('Amount Spent Wise', Url::toRoute([
            '/pms/client/spend',
            'company_id' => $company_id
        ]));

        $this->context->addPanelUrl('Country-wise Client\'s Count', Url::toRoute([
            '/pms/client/country',
            'company_id' => $company_id
        ]));
        $this->context->endPanel();
        ?>


		</div>
	</div>
</div>

