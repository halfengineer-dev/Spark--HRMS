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

					<div class="mb-20 mt-20">
							 <?php
        $form = TActiveForm::begin([
            'action' => Url::toRoute('/report/user/wfh-employees'),
            'id' => 'user-form',
            'method' => "GET",
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
   			<div class="col-md-3">
							<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control'
            ]);
            ?>
        </div>
						<div class="col-md-3">
							<label>Durtaion</label>
            <?php

            echo Html::dropDownList('duration', $duration, [
                'yearly' => 'Yearly',
                'monthly' => 'Monthly'
            ], [
                // 'prompt' => '---Select ---',
                'class' => 'form-control'
            ]);
            ?>
        </div>

						<div class="col-md-3">
							<label><?php echo ($duration == 'yearly')? 'Year':'Month'?></label>
<?php
echo DatePicker::widget([
    'name' => 'year',
    'value' => ($duration == 'yearly') ? $year . '-01-01' : $year . '-01',
    'dateFormat' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
    'options' => [
        'autoclose' => true,
        'minViewMode' => '1'
    ],
    'clientOptions' => [
        'maxDate' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
        'changeYear' => true,
        'changeMonth' => ($duration == 'yearly') ? false : true
    ]
]);
?>

					</div>
						<div class="col-md-2">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'milestone-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
    </div>

<?php TActiveForm::end(); ?>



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
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'label' => 'Company',
                'value' => function ($data) {
                    return isset($data->user->profile) ? $data->user->profile->company->title : "NA";
                }
            ],

            'date:date',
            [
                'label' => 'State',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getStateBadge();
                }
            ],
            'workTime',
            [
                'label' => 'Current Salary',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->lastSalary()->gross;
                }
            ],

            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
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