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
            'pms/calendar/my-record'
        ]));

        $this->context->addPanelUrl('Release', Url::toRoute([
            'pms/calendar/my'
        ]));
        $this->context->addPanelUrl('Attendance', Url::toRoute([
            'attendance/calendar/my'
        ]));
        $this->context->addPanelUrl('Holidays', Url::toRoute([
            'attendance/calendar/holiday'
        ]));

        $this->context->addPanelUrl('All Release', Url::toRoute([
            'pms/calendar/release'
        ]));

        $this->context->addPanelUrl('Trainings', Url::toRoute([
            'training/calendar/training'
        ]));

        if (User::hasDepartment('HR')) {
            $this->context->addPanelUrl('All Attendance', Url::toRoute([
                'attendance/calendar/attendance'
            ]));
            $this->context->addPanelUrl('Birthday', Url::toRoute([
                'employee/calendar/birthday'
            ]));
            $this->context->addPanelUrl('Clear/Exits', Url::toRoute([
                'employee/calendar/relieve'
            ]));
            $this->context->addPanelUrl('Review/Appraisal', Url::toRoute([
                'employee/calendar/appraisal'
            ]));
        }
        $this->context->endPanel();
        ?>
		</div>
	</div>
</div>