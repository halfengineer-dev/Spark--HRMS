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
use yii\jui\Tabs;
use yii\jui\DatePicker;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Html;
use yii\helpers\Url;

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
$this->params['breadcrumbs'][] = Yii::t('app', 'Milestone');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Users');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
			<div class="row">
			<div class="col-md-12">
					<ul class="nav nav-tabs">
						<li <?php if($duration == 'yearly'){?> class="active" <?php }?>><a
							href="<?=Url::to(['report', 'duration' => 'yearly'])?>">Yearly</a></li>
						<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
							href="<?=Url::to(['report', 'duration' => 'monthly'])?>">Monthly</a></li>

					</ul>
					</div>
				</div>
				<div class="content-section clearfix">
					<div class="row">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'user-form',
            'method' => "GET"
        ]);

        ?>
						<div class="col-md-4">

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

						<div class="col-md-6">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'milestone-form-submit','class' =>  'btn btn-success' ]) ?>
    </div>
 <?php TActiveForm::end(); ?>
</div>
<?php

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
            'categories' => array_keys($data)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Users'
            ]
        ],
        'series' => [
            [
                'name' => 'New Users',
                'data' => array_values($data)
            ],
            [
                'name' => 'Deleted Users',
                'data' => array_values($deletedUser)
            ]
        ]
    ]
]);

// Todo:start here
echo Tabs::widget([
    'items' => [
        [
            'label' => 'Active',
            'content' => $this->render('/user/_profile.php', [
            'dataProvider' => User::userReport(User::STATE_ACTIVE,'created_on',$year),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'InActive',
            'content' => $this->render('/user/_profile.php', [
                'dataProvider' => User::userReport(User::STATE_INACTIVE,'updated_on',$year),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Banned',
            'content' => $this->render('/user/_profile.php', [
            'dataProvider' => User::userReport(User::STATE_BANNED,'updated_on',$year),
                'searchModel' => $searchModel
            ])
        ],
        [
            'label' => 'Removed',
            'content' => $this->render('/user/_profile.php', [
            'dataProvider' => User::userReport(User::STATE_DELETED,'updated_on',$year),
                'searchModel' => $searchModel
            ])
        ]
    ]
]);

?>
	
				</div>

			</div>
		</div>
	</div>

</div>