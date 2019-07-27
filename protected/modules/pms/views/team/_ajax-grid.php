<?php

use app\components\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\User;
use yii\helpers\Url;
/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */

?>

<?php
//if (! empty($menu))
   // echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions'])? $menu['htmlOptions']:null);
?>
<div class="wrapper">
	<div class="panel panel-margin">
		<div class="panel-body">

			<div class="content-section clearfix">
				<ul class="pull-right btn-group list-inline">
					<li> <?php echo Html::a('Manage Users',Url::toRoute(['project/assign','id' => $searchModel->project_id]),['class'=>'glyphicon glyphicon-plus btn btn-warning'])?>
					</li>
					<li><?php echo Html::a('Delete Users',Url::toRoute(['project/delete-user','id' => $searchModel->project_id]),['class'=>'glyphicon glyphicon-trash btn btn-warning'])?>
					</li>
				</ul>

			</div>

<?php Pjax::begin(['id'=>'project-platform-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>

 <?php

    echo TGridView::widget([
        'id' => 'project-platform-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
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