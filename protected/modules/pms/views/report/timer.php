<?php
use yii\jui\Tabs;
use app\modules\pms\models\Timer;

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
	<div class="card">
		<?=  \app\components\PageHeader::widget(['title'=>'Timers']); ?>			
	
	</div>

	<div class="card ">
		<div class="card-body">

			<div class="content-section">
    <?php

    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Running',

                'content' => $this->render('_timer-report', [
                    'tab' => 1,
                    'dataProvider' => Timer::teamTimers()
                ])
            ],
            [
                'label' => 'Not Running',
                'content' => $this->render('_list-report', [
                    'tab' => 2,
                    'dataProvider' => Timer::teamNoTimers()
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
