<?php
use app\modules\attendance\models\Record;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TBaseDashBox;
use app\modules\attendance\models\LeaveRequest;
use app\base\TDashboard;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Events'),
    'url' => [
        'index'
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>

<div class="wrapper">
	<div class="card">
		<div class="card-body pb-0">
<?php
$today = date('Y-m-d');

echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'state' => Record::STATE_ABSENT,
                'Record[day]' => $today
            ]),

            'data' => Record::getPresent(Record::STATE_ABSENT)->count(),
            'header' => "Today Absent User"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'Record[day]' => $today
            ]),

            'data' => Record::getPresent(null)->count(),
            'header' => "Today  Users"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'state' => Record::STATE_PRESENT,
                'Record[day]' => $today
            ]),

            'data' => Record::getPresent()->count(),
            'header' => "Today Working"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'state' => Record::STATE_PRESENT,
                'Record[day]' => $today
            ]),

            'data' => Record::getPresentInOffice()->count(),
            'header' => "Today Present User"
        ],
        [
            'url' => Url::toRoute([
                '/attendance/record/index',
                'state' => Record::STATE_LEAVE,
                'Record[day]' => $today
            ]),

            'data' => Record::getPresent(Record::STATE_LEAVE)->count(),
            'header' => "Today On Leave"
        ]
    ]
]);
?>
</div>
	</div>

	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>
		</div>
	</div>


	<div class="card">

		<div class="card-body">
			<div class="row">
				<div class="col-md-6">

<?php
$present = Record::monthly(Record::STATE_PRESENT, null, 'day');
$absent = Record::monthly(Record::STATE_ABSENT, null, 'day');
$leave = LeaveRequest::monthly(LeaveRequest::STATE_APPROVED, null, 'start_date');
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Monthly  '
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($present)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'Count'
            ]
        ],
        'series' => [
            [
                'name' => 'Present User',
                'data' => array_values($present),
                'color' => '#3c763d'
            ],
            [
                'name' => 'Absent User',
                'data' => array_values($absent),
                'color' => '#a94442'
            ],
            [
                'name' => 'On Leave',
                'data' => array_values($leave),
                'color' => 'blue'
            ]
        ]
    ]
]);
?>

</div>
				<div class="col-md-6">

<?php

$final = [];

$result = [];
$record['name'] = "Present";
$record['y'] = Record::findActive(Record::STATE_PRESENT)->andWhere([
    'day' => $today
])->count();

$final[] = $record;

$record['name'] = "Absent";
$record['y'] = Record::findActive(Record::STATE_ABSENT)->andWhere([
    'day' => $today
])->count();

$final[] = $record;

$record['name'] = "Leave";
$record['y'] = LeaveRequest::findActive(LeaveRequest::STATE_APPROVED)->andWhere([
    'start_date' => $today
])->count();

$final[] = $record;

foreach ($final as $key => $record) {
    $result[] = [
        'name' => $record['name'],
        'y' => (int) $record['y'],
        'colorByPoint' => true
    ];
}
$result_new = [
    [
        'name' => 'Present',
        'y' => 2
    ],
    [
        'name' => 'Absent',
        'y' => 1
    ],
    [
        'name' => 'Leave',
        'y' => 1
    ]
];

echo Highcharts::widget([
    'scripts' => [
        'highcharts-3d',
        'modules/exporting'
    ],

    'options' => [
        'credits' => array(
            'enabled' => false
        ),
        'chart' => [
            'plotBackgroundColor' => null,
            'plotBorderWidth' => null,
            'plotShadow' => false,
            'type' => 'pie'
        ],
        'title' => [
            'text' => 'Statistics'
        ],
        'tooltip' => [
            'valueSuffix' => ''
        ],
        'plotOptions' => [
            'pie' => [
                'allowPointSelect' => true,
                'cursor' => 'pointer',
                'dataLabels' => [
                    'enabled' => true
                ],
                // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                'showInLegend' => true
            ]
        ],

        'htmlOptions' => [
            'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
        ],
        'series' => [
            [
                'name' => 'Total Count',
                'colorByPoint' => true,
                'data' => $result
            ]
        ]
    ]
]);

?>
</div>
			</div>
		</div>

	</div>
	<div class="clearfix"></div>
	<div class="card">
		<div class="card-body">
 <?php
echo TDashboard::widget([
    'items' => [
        [
            'label' => 'Recent Activities',
            'url' => Url::toRoute([
                '/feed/module',
                'id' => $this->context->module->id
            ])
        ]
    ]
]);
?>

      </div>

	</div>
</div>