<?php
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Team;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="panel panel-margin">
		<div class="panel-body">

			<div class="content-section clearfix">
				<ul class="pull-right btn-group list-inline">
					<li> <?php echo Html::a('Manage Users',Url::toRoute(['project/assign','id' => $model->id]),['class'=>'glyphicon glyphicon-plus btn btn-warning'])?>
					</li>
					<li><?php echo Html::a('Delete Users',Url::toRoute(['project/delete-user','id' => $model->id]),['class'=>'glyphicon glyphicon-trash btn btn-warning'])?>
					</li>
				</ul>

			</div>
<?php Pjax::begin(['id'=>'project-platform-pjax-grid']); ?>

<?php $dataProvider = Team::getTeamUsers ($model->id);?>
    <?php

    echo TGridView::widget([
        'id' => 'project-platform-grid-view',
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [

            'user_id',
            [

                'attribute' => 'full_name',
                'format' => 'raw',
                'value' => function ($data) {
                return ($data->user != null)? $data->getRelatedDataLink('user_id'):"";
                }
            ],
            [

                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return ($data->getWorkTime() != null) ? gmdate("H:i:s", $data->getWorkTime()) : "";
                }
            ],
            [

                'header' => '<a>Average Hourly Rate</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getAvgRate();
                }
            ],
            [

                'header' => '<a>Rate</a>',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTotalRate();
                }
            ],
            [

                'header' => '<a>Role Id</a>',
                'format' => 'raw',
                'value' => function ($data) {  
                     return isset($data->user->role)? $data->user->role->title :"";
                }
            ],
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{delete}',
                'visible' => User::hasRole('Manager'),
                'buttons' => [
                    'delete' => function ($url, $model, $key) {
                        if ($model->getWorkTime() == null) {
                            return Html::a("<span class='fa fa-trash-o' title='Delete'></span> ", [
                                'project/assign',
                                'id' => $model->project_id,
                                'action' => 'remove',
                                'user' => $model->user_id
                            ], [
                                'class' => 'btn btn-danger'
                            ]);
                        }
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
		</div>

	</div>
</div>


