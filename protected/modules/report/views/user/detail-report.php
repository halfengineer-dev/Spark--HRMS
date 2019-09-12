<?php
use yii\jui\Tabs;
use app\models\UserStatus;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'User'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
	<div class=" panel ">
	<header class="panel-heading head-border"> <?php echo Yii::t('app','Detailed Report');?> </header>
		<div class="panel-body">
			    <?php
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Users Status Sent',
                'content' => $this->render('_user-status', [
                    'dataProvider' => $dataProvider,
                    'tab' => 2,
                ])
            ],
            [
                'label' => 'Users Status Not Sent',
                'content' => $this->render('_status-notsent', [
                    'dataProvider' => UserStatus::getNotSent($date),
                    'tab' => 1,
                ])
            ],
          
                 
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
