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
use app\base\TBaseDashBox;
use app\components\TActiveForm;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report')
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Assignment')
];
?>
<div class="wrapper">
    <div class="card">
        <div class="card-body pb-0">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => "#",
            'data' => $count_assigned,
            'header' => "User Having Task"
        ],
        [
            'url' => "#",
            'data' => $count_unassigned,
            'header' => "User Having N0 Task"
        ]
    ]
]);

?>
</div>
</div>

	<div class="card">
		<header class="card-header head-border"> <?php echo Yii::t('app','Assignment');?> </header>
		<div class="card-body">
			<div class=" mb-20">
							 <?php
        $form = TActiveForm::begin([
            'action' => [
                '/report/user/index'
            ],
            'method' => "GET",
            'options'=>[
                'class'=>'row'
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
			<div class="content-section clearfix">
				<?php

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Active Users [' . ($count_assigned + $count_unassigned) . ']',
                'content' => $this->render('_grid.php', [
                    'tab' => 1,
                    'dataProvider' => $active,
                    'searchModel' => $searchModel,
                ])
            ],
            [
                'label' => 'Users Having Tasks[' . $count_assigned . ']',
                'content' => $this->render('_grid.php', [
                    'tab' => 2,
                    'dataProvider' => $assignedDataProvider,
                    'searchModel' => $searchModel,
                ])
            ],
            [
                'label' => 'Users Having No Task [' . $count_unassigned . ']',
                'content' => $this->render('_grid.php', [
                    'tab' => 3,
                    'dataProvider' => $unAssignedDataProvider,
                    'searchModel' => $searchModel,
                ])
            ]
        ]
    ]);
    ?>


			</div>
		</div>
	</div>

</div>
