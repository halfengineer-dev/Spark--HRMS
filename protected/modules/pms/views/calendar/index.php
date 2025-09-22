<?php
use app\models\User;
use yii\helpers\Url;
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header">   <?php echo ucwords(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
        		<?php
        $this->context->startPanel();

        if (User::hasRankGreaterThan(9000)) {
            $this->context->addPanelUrl('All', Url::toRoute([
                '/pms/calendar/all',
                'id' => $id
            ]));
        }

        $this->context->addPanelUrl('Release', Url::toRoute([
            '/pms/calendar/release',
            'id' => $id
        ]));
        $this->context->addPanelUrl('Meeting', Url::toRoute([
            '/pms/calendar/meeting',
            'id' => $id
        ]));
        $this->context->addPanelUrl('Milestone', Url::toRoute([
            '/pms/calendar/milestone',
            'id' => $id
        ]));
        $this->context->addPanelUrl('Task', Url::toRoute([
            '/pms/calendar/task',
            'id' => $id
        ]));

        if (User::hasRankGreaterThan(9000)) {
            $this->context->addPanelUrl('Invoice', Url::toRoute([
                '/pms/calendar/invoice',
                'id' => $id
            ]));
        }
        if (User::hasRankGreaterThan(9000)) {
            $this->context->addPanelUrl('Team', Url::toRoute([
                '/pms/calendar/team',
                'id' => $id
            ]));
        }
        $this->context->endPanel();
        ?>
		</div>
	</div>
</div>