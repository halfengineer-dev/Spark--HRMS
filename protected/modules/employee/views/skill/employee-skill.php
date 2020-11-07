<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use app\models\search\UserStatus as UserStatusSearch;
use yii\helpers\Url;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */

$skillLevels = [
    '1',
    '2',
    '3',
    '4',
    '5',
    '6',
    '7',
    '8',
    '9',
    '10'
];
?>

<style>
#skill-list-grid-view td:last-child {
	max-width: 250px;
	white-space: normal;
}

td .level-list a.btn {
	margin: 2px 2px !important;
	min-width: 80px;
}
</style>
<div class="wrapper">
	<div class="card ">
		<div class="card-header">
		
         <?php echo strtoupper('User Skills'); ?>
      </div>
		<div class="card-body">

			<div class="row">
				<div class="col-lg-8">
				
					 <?php
                    echo TGridView::widget([
                        'id' => 'skill-list-grid-view',
                        'dataProvider' => $dataProvider,
                        'summary' => false,
                        'filterModel' => $searchModel,
                        'enableRowClick' => false,
                        'tableOptions' => [
                            'class' => 'table table-bordered'
                        ],
                        'columns' => [

                            'title',
                            [
                                'attribute' => 'type_id',
                                'format' => 'raw',
                                'value' => function ($data) {
                                    return $data->getRelatedDataLink('type_id');
                                }
                            ],
                            [
                                'label' => 'Level',
                                'format' => 'raw',
                                'value' => function ($data) use ($employee) {

                                    return $employee->getSkillLevel($data->id);
                                }
                            ],
                            [
                                'class' => 'app\components\TActionColumn',
                                'header' => '<a>Actions</a>',
                                'template' => '{skill_level}{skill_delete}',
                                'buttons' => [
                                    'skill_level' => function ($url, $model, $key) use ($employee, $skillLevels) {

                                        $button = '<div class="level-list">';
                                        $class = '';
                                        foreach ($skillLevels as $level) {

                                            if ($level < 3) {
                                                $class = ' btn btn-danger';
                                            }
                                            if ($level > 3 && $level < 7) {
                                                $class = 'btn btn-warning';
                                            }
                                            if ($level > 7) {
                                                $class = ' btn btn-success';
                                            }
                                            $button .= Html::a($level, Url::toRoute([
                                                '/employee/skill/add',
                                                'id' => $employee->employee_id,
                                                'sid' => $model->id,
                                                'level' => $level,
                                                'action' => 'add'
                                            ]), [
                                                'class' => $class
                                            ]);
                                        }
                                        $button .= '</div>';
                                        return $button;
                                    },
                                    'skill_delete' => function ($url, $model, $key) use ($employee) {

                                        $button = Html::a('Delete', Url::toRoute([
                                            '/employee/skill/add',
                                            'id' => $employee->employee_id,
                                            'sid' => $model->id,
                                            'action' => 'delete'
                                        ]), [
                                            'class' => 'btn btn-danger'
                                        ]);
                                        return $button;
                                    }
                                ],
                                'visibleButtons' => [
                                    'skill_level' => function ($model, $key, $index) use ($arr) {
                                        if (! in_array($model->id, $arr)) {
                                            return true;
                                        }
                                        return false;
                                    },
                                    'skill_delete' => function ($model, $key, $index) use ($arr) {
                                        if (in_array($model->id, $arr)) {
                                            return true;
                                        }
                                        return false;
                                    }
                                ]
                            ]
                        ]
                    ]);
                    ?>
				</div>
				<div class="col-lg-4">
		 <?php
        $searchModel = new UserStatusSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            't.created_by_id' => \Yii::$app->user->id
        ]);
        ?>
        <?php
        echo $this->render('@app/views/user-status/learn_today', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
				</div>	
				</div>
		</div>
	</div>
</div>

