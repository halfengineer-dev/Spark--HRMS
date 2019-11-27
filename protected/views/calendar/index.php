<?php
use yii\jui\Tabs;
use yii\helpers\Url;
use app\models\User;
?>
<div class="wrapper">
	<div class="panel">
		<header class="panel-heading head-border">   <?php echo ucwords(Yii::$app->controller->action->id); ?> </header>
		<div class="panel-body">
        		<?php
        $this->context->startPanel();
        $this->context->addPanelUrl('My', Url::toRoute([
            'calendar/my'
        ]));

        if (User::hasRankGreaterThan(9000)) {
            $this->context->addPanelUrl('Project Calendar', Url::toRoute([
                'pms/project/calendar'
            ]));
        }
        $this->context->addPanelUrl('Trainings', Url::toRoute([
            'calendar/training'
        ]));

        if (User::hasDepartment('HR')) {
            $this->context->addPanelUrl('Attendance', Url::toRoute([
                'attendance/calendar/attendance'
            ]));
            $this->context->addPanelUrl('Birthday', Url::toRoute([
                'hris/calendar/birthday'
            ]));
            $this->context->addPanelUrl('Clear/Exits', Url::toRoute([
                'hris/calendar/relieve'
            ]));
            $this->context->addPanelUrl('Review/Appraisal', Url::toRoute([
                'hris/calendar/appraisal'
            ]));
        }
        $this->context->endPanel();
        ?>
		</div>
	</div>
</div>