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
use app\components\grid\TGridView;
use app\models\User;
use miloschuman\highcharts\Highcharts;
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
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Users');?> </header>
		<div class="task-index card-body">


			<div class="mb-20 mt-20">
							 <?php
        $form = TActiveForm::begin([
            'action' => Url::toRoute('/report/user/report'),
            'id' => 'user-form',
            'method' => "GET",
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>

				

				<div class="col-md-3">
					<label>Year</label>
<?php
echo DatePicker::widget([
    'name' => 'year',
    'value' => $year . '-01-01',
    'dateFormat' => 'yyyy',
    'options' => [
        'autoclose' => true,
        'minViewMode' => '1'
    ],
    'clientOptions' => [
        'maxDate' => 'yyyy',
        'changeYear' => true,
        'changeMonth' => false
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
$change = array_map(function ($plus, $minus) {
    return $plus - $minus;
}, array_values($users), array_values($deletedUsers));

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
            ],
            [
                'name' => 'Change ',
                'data' => $change
            ],
            [
                'name' => 'Active ',
                'data' => array_values($activeUsers)
            ]
        ]
    ]
]);

?>
</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="table-responsive">
			
			<?php

echo TGridView::widget([
    'id' => 'user-report-grid-view',
    'dataProvider' => $dataProvider,
    'enableRowClick' => false,
    'showToolbar' => false,
    'columns' => [
        [
            'header' => '<a>Time</a>',
            'value' => 'time'
        ],

        [
            'header' => '<a> Users</a>',
            'value' => 'activeUsers'
        ],
        
        [
            'header' => '<a> DeletedUsers</a>',
            'value' => 'deletedUsers'
        ],
        
        [
            'header' => '<a> NewUsers</a>',
            'value' => 'newUsers'
        ]
    ]
]);
?>
</div>
		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="table-responsive">
<?php
$active = User::userReport(null, 'last_visit_time', $year, $company_id);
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