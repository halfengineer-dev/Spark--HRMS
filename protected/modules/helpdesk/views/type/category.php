<?php
use app\components\TDashBox;
use app\modules\helpdesk\models\Permission;
use app\modules\helpdesk\models\Ticket;
use yii\helpers\Url;
?>

<div class="wrapper">
	<div class="panel">

		<div class="panel-body">
		
<?php
echo TDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                'permission/add',
                'id' => $id
            ]),
            
            'data' => Permission::findActive()->count(),
            'header' => 'Permission Based'
        ],
        [
            'url' => Url::toRoute([
                'ticket/add',
                'id' => $id
            ]),
            
            'data' => Ticket::findActive()->count(),
            'header' => 'Report Based'
        ]
        ]
    ]);
        ?>
        
</div>
	</div>
	</div>