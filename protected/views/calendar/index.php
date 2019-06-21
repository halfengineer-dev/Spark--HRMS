<?php
use app\base\TPageHeader;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Calendars'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');

?>


<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<div class=" panel ">
				<div class="calendar-index">

<?=  TPageHeader::widget(); ?>
<div class="panel-body">
						<div class="content-section clearfix">
	<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Calender',
            'content' => $this->render('/calendar/attendence')
        ],
        [
            'label' => 'Birthdays & Anniversaries',
            'content' => $this->render('/calendar/occasion')
        ],
        [
            'label' => 'HR',
            'content' => $this->render('/calendar/appraisal')
        ],
        [
            'label' => 'Projects',
            'content' => $this->render('/calendar/project')
        ]
    ]
]);
?>

</div>
					</div>


				</div>
			</div>
		</div>
		<div class="page-head"></div>

	</div>
</div>

