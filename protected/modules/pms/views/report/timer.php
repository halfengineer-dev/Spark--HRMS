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
	<div class=" panel ">
		<div class="panel-body">
		<?=  \app\components\PageHeader::widget(['title'=>'Timers']); ?>			
		
		</div>
	</div>

		<div class="panel panel-margin">
			<div class="panel-body">

				<div class="content-section clearfix">
    <?php

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Running',
           
                'content' => $this->render('_timer-report', [
                    'tab' => 1,
                    'dataProvider' => $model->teamTimers()
                ])
            ],
            [
                'label' => 'Not Running',
                'content' => $this->render('_list-report', [
                    'tab' =>2,
                    'dataProvider' => $model->teamNoTimers()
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
