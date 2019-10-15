<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
use app\components\TActiveForm;
use app\models\User;
use app\modules\company\models\Company;
use miloschuman\highcharts\Highcharts;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'User');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<header class="panel-heading head-border"> <?php echo Yii::t('app','Users');?> </header>
			<div class="task-index panel-body">

				<ul class="nav nav-tabs">
					<li <?php if($duration == 'yearly'){?> class="active" <?php }?>><a
						href="<?=Url::to(['report', 'duration' => 'yearly','id'=> isset($company_id)?$company_id:null])?>">Yearly</a></li>
					<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
						href="<?=Url::to(['report', 'duration' => 'monthly','id'=>  isset($company_id)?$company_id:null])?>">Monthly</a></li>

				</ul>
				<div class=" row mb-20 mt-20">
							 <?php
        $form = TActiveForm::begin([
            'id' => 'user-form',
            'method' => "GET"
        ]);
        ?>
     	
			<div class="col-sm-6">
						<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control'
            ]);
            ?>
        </div>

					<div class="col-md-4">
						<label><?php echo ($duration == 'yearly')? 'Year':'Month'?></label>
<?php
echo DatePicker::widget([
    'name' => 'year',
    'value' => $year,
    'dateFormat' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
    'options' => [
        'autoclose' => true,
        'minViewMode' => '1'
    ],
    'clientOptions' => [
        'maxDate' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
        'changeYear' => true,
        'changeMonth' => ($duration == 'yearly') ? false : true
    ]
]);
?>

					</div>
					<div class="col-md-2">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'milestone-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
    </div>

	
		
<?php TActiveForm::end(); ?>
</div>
  <?php

if ($duration != "yearly") {
    $year = isset($year) ? $year : date('Y-m');
    $users = User::daily(null, null, 'created_on', $year);
    $deletedUsers = User::daily([
        User::STATE_DELETED,
        User::STATE_BANNED
    ], null, 'last_visit_time', $year);
} else {
    $year = isset($year) ? $year : date('Y');
    $users = User::monthly(null, null, 'created_on', $year);
    $deletedUsers = User::monthly([
        User::STATE_DELETED,
        User::STATE_BANNED
    ], null, 'last_visit_time', $year);
}
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Users Report'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($users)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Users'
            ]
        ],
        'series' => [
            [
                'name' => 'New Users',
                'data' => array_values($users)
            ],
            [
                'name' => 'Deleted Users',
                'data' => array_values($deletedUsers)
            ]
        ]
    ]
]);

$active = User::userReport(User::STATE_ACTIVE, 'created_on', $year, $company_id);
$inactive = User::userReport(User::STATE_INACTIVE, 'last_visit_time', $year, $company_id);
$banned = User::userReport(User::STATE_BANNED, 'last_visit_time', $year, $company_id);
$deleted = User::userReport(User::STATE_DELETED, 'last_visit_time', $year, $company_id);

// Todo:start here
echo Tabs::widget([
    'items' => [
        [
            'label' => 'Active [' . $active->query->count() . ']',
            'content' => $this->render('/user/_profile.php', [
                'tab' => 1,
                'dataProvider' => $active
            ])
        ],
        [
            'label' => 'InActive [' . $inactive->query->count() . ']',
            'content' => $this->render('/user/_profile.php', [
                'tab' => 2,
                'dataProvider' => $inactive
            ])
        ],
        [
            'label' => 'Banned [' . $banned->query->count() . ']',
            'content' => $this->render('/user/_profile.php', [
                'tab' => 3,
                'dataProvider' => $banned
            ])
        ],
        [
            'label' => 'Removed [' . $deleted->query->count() . ']',
            'content' => $this->render('/user/_profile.php', [
                'tab' => 4,
                'dataProvider' => $deleted
            ])
        ]
    ]
]);

?>      
</div>
		</div>

	</div>
</div>
