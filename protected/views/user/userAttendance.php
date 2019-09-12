<?php
use yii\widgets\Pjax;
use app\components\TGridView;
use yii\data\ActiveDataProvider;
use app\models\User;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>

  <?php Pjax::begin(['id'=>'record-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
    echo TGridView::widget([
        'id' => 'record-ajax-grid-view',
        'dataProvider' =>  new ActiveDataProvider(['query' => $model->getAttendanceRecord()]),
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
                            'attribute' => 'type_id',
                            'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                            'value' => function ($data) {
                            return $data->getType();
                            }
                            ],
                            [
                                'attribute' => 'in_time',
                                'format' => 'raw',
                                'value' => function ($data) {
                                return $data->getInTimeOptions();
                                }
                                ],
                                [
                                    'attribute' => 'out_time',
                                    'format' => 'raw',
                                    'value' => function ($data) {
                                    return $data->getOutTimeOptions();
                                    }
                                    ],
                                    [
                                        'attribute' => 'total_working_hours',
                                        'format' => 'raw',
                                        'value' => function ($data) {
                                        return $data->getTotalTime();
                                        }
                                        ],
                                        'is_verified:boolean'
                ]
    ]);
    ?>
<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
