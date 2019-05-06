<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\User;
use app\modules\logger\models\Log;
use app\modules\pms\models\Task;
use app\modules\workflow\models\Approval;
use app\modules\workflow\widgets\Workflow;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<?=Notices::widget(); ?>
<?=Workflow::widget(); ?>

<div class="wrapper">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/user/index'
            ]),

            'data' => User::findActive()->count(),
            'header' => User::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/pms/task/index'
            ]),

            'data' => Task::pendingTasks()->count(),
            'header' => "Pending Tasks"
        ],
        [
            'url' => Url::toRoute([
                '/workflow/approval/index'
            ]),

            'data' => Approval::findActive(0)->count(),
            'header' => Approval::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/logger/log/index'
            ]),

            'data' => Log::find()->count(),
            'header' => Log::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/email-queue/index'
            ]),

            'data' => EmailQueue::findActive(0)->count(),
            'header' => EmailQueue::label(2)
        ]
    ]
]);

?>

	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="clearfix"></div>
	<div class="panel">
		<div class="panel-body">
				<?php
    $searchModel = new \app\modules\pms\models\search\Task();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);
    $dataProvider->query->andWhere([
        'assign_to_id' => Yii::$app->user->id
    ]);
    // $dataProvider->pagination = false;
    ?>
				<?php

    echo $this->render('//dashboard/_ajax-grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>

</div>

