<?php
use yii\jui\Tabs;
use yii\widgets\Pjax;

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
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index">
				<h3>
			<?php echo Yii::t('app','Timers');?>
			</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">

				<div class="content-section clearfix">
		<?php Pjax::begin(['id'=>'timer-pjax-grid']); ?>
    <?php

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Running',
           
                'content' => $this->render('_timer-report', [
                    'dataProvider' => $dataProvider
                ])
            ],
            [
                'label' => 'Not Running',
                'content' => $this->render('_timer-report', [
                    'dataProvider' => $dataProvider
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
	</div>

</div>