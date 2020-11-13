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
        $this->context->addPanelUrl('My', Url::toRoute([
            'calendar/my'
        ]));
        
        $this->context->addPanelUrl('My Attendance', Url::toRoute([
            'attendance/calendar/my-attendance'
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