<?php
use app\components\TGridView;
use app\models\User;
use app\modules\pms\models\Team;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\modules\pms\models\Task;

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
					<li> <?php echo Html::a('',Url::toRoute(['/gitlab/commit/add','id' => $model->id]),['class'=>'glyphicon glyphicon-plus btn btn-warning'])?>
					</li>
				</ul>

			</div>
<?php Pjax::begin(['id'=>'project-platform-pjax-grid']); ?>

<?php $dataProvider = Task::getAllCommits($model->id);?>
    <?php

    echo TGridView::widget([
        'id' => 'project-platform-grid-view',
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            [
                
                'attribute' => 'url',
                'format' => 'raw',
                'value' => function ($data) {
                return isset( $data->url ) ? Html::a("$data->title",$data->url,["target"=>"_blank"]) : $data->title;
                }
                ],
            'created_on:datetime',
            [

                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->createdBy != null ? $data->createdBy->full_name : null;
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{view} {delete}',
         
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
		</div>

	</div>
</div>


