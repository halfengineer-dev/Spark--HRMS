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
use app\components\notice\Notices;
use app\modules\pms\models\Client;
use app\modules\pms\models\Milestone;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Url;
use yii\jui\Tabs;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<div class="wrapper">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => "#",
            'data' => $count_assigned,
            'header' => "USER HAVING TASK"
        ],
        [
            'url' => "#",
            'data' =>$count_unassigned,
            'header' => "USER HAVING NO TASK"
        ]
    ]
]);

?>


	<div class="panel">

		<div class="panel-body">
			<div class="content-section clearfix">
				<?php

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Active Users',
                'content' => $this->render('_grid.php', [
                    'dataProvider' => $active,
                   // 'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Users Having Tasks',
                'content' => $this->render('_grid.php', [
                    'dataProvider' => $assignedDataProvider,
                  //  'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Users Having No Task',
                'content' => $this->render('_grid.php', [
                    'dataProvider' => $unAssignedDataProvider,
                  //  'searchModel' => $searchModel
                ])
            ]
        ]
    ]);
    ?>


			</div>
		</div>
	</div>

</div>
