<?php
use app\base\TPageHeader;
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\widgets\Pjax;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\UserStatus $searchModel
 */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'User Status'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="card">
		<div class="user-status-index">
			<?=  TPageHeader::widget(["title" => "Employees Report"]); ?>
		</div>

	</div>
	<div class="card">
		<header class="card-header"><?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">

				<div class="task-index card-body">



<?php Pjax::begin(['id'=>'user-status-pjax-grid',"enablePushState"=>false,"enableReplaceState"=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'user-status-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],

            [
                'label' => 'Company',
                'value' => function ($data) {
                    return isset($data->user->profile) ? $data->user->profile->company->title : "NA";
                }
            ],

            // 'date:date',
            [
                'label' => 'State',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getStateBadge();
                }
            ],
            // 'workTime',
            [
                'label' => 'Current Salary',
                'format' => 'raw',
                'value' => function ($data) {
                    $salary = $data->user->lastSalary();
                    return $salary ? $salary->gross : 0;
                }
            ],

            [
                'attribute' => 'is_on_site',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getWorkType();
                }
            ],
            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'template' => User::isAdmin() ? "{view} {update}{delete}" : "{view} {update}",
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
			</div>
		</div>
	</div>