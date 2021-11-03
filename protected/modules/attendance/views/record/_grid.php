<?php
use app\components\MassAction;
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\models\User;
use app\modules\attendance\models\Record;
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
 * @var app\modules\attendance\models\search\Record $searchModel
 */

?>
<?php
if (User::isAdmin()) {
    echo MassAction::widget([
        'url' => Url::toRoute([
            'record/mass'
        ]),
        'grid_id' => 'record-grid-view',
        'pjax_grid_id' => 'record-pjax-grid'
    ]);
}
?>
<?php
$form = TActiveForm::begin([
    'id' => 'my-submit-form',
    'action' => [
        'export',
        'export' => 1
    ],

    'method' => 'get'
]);

?>
<div class="row">
	<div class="col-md-3">
		<label>Company</label>
         <?php

        echo Html::dropDownList('', 'company_id', ArrayHelper::map(Company::findActive()->all(), 'id', 'title'));
        ?>
        </div>
	<div class="col-md-9">

		<div class="row">
			<div class="col-md-6">


				<label>Month</label> <br>
                    <?php

                    echo DatePicker::widget([
                        'name' => 'date',
                        'attribute' => 'date',
                        'value' => isset($_GET['date']) && $_GET['date'] != null ? $_GET['date'] : date('Y-m'),
                        'dateFormat' => 'yyyy-MM',
                        'options' => [
                            'autoclose' => true,
                            'endDate' => date("Y-m"),
                            'minViewMode' => 'months'
                        ],
                        'clientOptions' => [
                            'maxDate' => 'yyyy-MM',
                            'changeYear' => true
                        ]
                    ]);
                    ?>>
        </div>
			<div class="col-md-3">
        
        	<?php

        echo Html::submitButton(Yii::t('app', 'Export'), [
            'id' => 'my-submit-form-submit',
            'class' => 'btn btn-success'
        ]);
        ?>   
              
        
        	</div>

		</div>


	</div>
</div>
<?php TActiveForm::end(); ?>
        

<?php Pjax::begin(['id'=>'record-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'record-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'attribute' => 'day',
                'format' => 'raw',
                'value' => function ($data) {
                    return date("Y-m-d l", strtotime($data->day));
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'work_type_id',
                'filter' => isset($searchModel) ? $searchModel->getWorkTypeOptions() : null,
                'value' => function ($data) {
                return $data->getWorkType();
                }
                ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'events',
                'value' => function ($data) {
                    return $data->getEvents()->count();
                }
            ],
            [
                'attribute' => 'in_time',
                'format' => 'time',
                'value' => function ($data) {
                return $data->getFirstIn();
                }
             ],
            'out_time:time',
            'is_verified:boolean',
            [
                'header' => '<a>User Status</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getStatus();
                }
            ],
            'created_on:datetime',
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


