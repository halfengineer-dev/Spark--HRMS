<?php
use yii\jui\Tabs;
use yii\helpers\Url;
?>
<div class="wrapper">
	<div class="panel">
			<header class="panel-heading head-border">   <?php echo ucwords(Yii::$app->controller->action->id); ?> </header>
			<div class="panel-body">
        		 <?php
                    echo Tabs::widget([
                        'items' => [
                            [
                                'label' => 'Last 30 Days',
                                'url' => Url::toRoute([
                                    '/attendance/record/attendance-record'
                                ])
                            ],
                            [
                                'label' => 'Last 60 Days',
                                'url' => Url::toRoute([
                                    '/attendance/record/attendance-record',
                                    'date' => 60
                                ])
                            ]
                        ]
                    ]);
                    ?>
		</div>
		</div>
</div>