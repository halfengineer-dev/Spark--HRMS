<?php
use app\base\TBaseDashBox;
use yii\helpers\Url;
use app\models\User;
?>
<div class="wrapper">
	<div class=" panel ">
		<div class=" panel-body about-body">
		<div class="row">
			<div class="col-sm-12">
			<h3 class="mb-20"><i class="fa fa-flask"></i> Performance</h3></div>
		</div>
<?php
$salary = $model->lastSalary ();
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                'user/view'
            ]),
            
            'data' => $model->getTotalWorkingHours() != null ? $model->getTotalWorkingHours() : 0,
            'header' => "Total Worked Hours"
        ],
        [
            'url' => Url::toRoute([
                'user/view'
            ]),
            
            'data' => $salary != null ? $salary->ctc : 0,
            'header' => "Current Salary"
        ],
        [
            'url' => Url::toRoute([
                'user/view'
            ]),
            
            'data' => $model->getHourlyRate(),
            'header' => "Hourly Rate"
        ],
    ]
]);
?>
</div>
</div>
</div>
