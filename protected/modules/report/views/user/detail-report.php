<?php
use yii\jui\Tabs;
use app\models\UserStatus;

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
		<?=  \app\components\PageHeader::widget(['title'=>'Detailed Report']); ?>			
		
		</div>
	</div>

	<div class="panel panel-margin">
		<div class="panel-body">

			<div class="content-section clearfix">
    <?php
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Users Status Not Sent',
                'content' => $this->render('_status-notsent', [
                    'dataProvider' => UserStatus::getNotSent($date),
                ])
            ],
            [
                'label' => 'Users Status Sent',
                'content' => $this->render('_user-status', [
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
