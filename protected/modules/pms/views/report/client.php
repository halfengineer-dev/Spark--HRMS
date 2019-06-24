<?php
use yii\jui\Tabs;
use yii\widgets\Pjax;
use app\modules\pms\models\Client;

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
		<?=  \app\components\PageHeader::widget(['title'=>'Client']); ?>
		</div>
	</div>

		<div class="panel panel-margin">
			<div class="panel-body">
			<div class="panel vd_map-widget widget">
						

						<div class="panel-body-list" style="display: block;">
							<div id="map1" style="height: 550px;"></div>
							<div class="vd_info br">
								<h5 class="text-right font-semibold">
									<!-- <strong>TOTAL FILES</strong> -->
								</h5>
								<!-- 12 -->
								
							</div>
						</div>
					</div>

				<div class="content-section clearfix">
		<?php Pjax::begin(['id'=>'timer-pjax-grid']); ?>
    <?php
  
    echo Tabs::widget([
        'items' => [
            [
                'label' => 'Active Clients',
                'content' => $this->render('active-client', [
                    'dataProvider' => Client::activeClients(),
                    'searchModel' => $searchModel
                ])
            ],
            [
                'label' => 'Country-wise Client\'s Count',
                'content' => $this->render('country', [
                    'dataProvider' => Client::countryCount(),
                ])
            ],
            [
                'label' => 'Amount Spent Wise',
                'content' => $this->render('amount', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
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
