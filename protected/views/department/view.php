<?php
use app\base\BasePageHeader;
use app\components\TDashboard;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\models\Department */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Departments'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="department-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>

    </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'department-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'title',
            'email:email',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getType()
            ],
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
            [
                'attribute' => 'parent_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('parent_id')
            ],
            [
                'attribute' => 'users',
                'format' => 'raw',
                'value' => $model->getUsers()->count()
            ],
            'created_on:datetime'
        ]
    ])?>


<?php  ?>

</div>
	</div>

	<div class="card">

		<div class="card-body">
<?php
echo TDashboard::widget([
    'items' => [
        'team' => [
            'label' => 'Recent Efforts',
            'url' => Url::toRoute([
                'pms/report/team',
                'id' => $model->id
            ])
        ]
    ]
]);
?></div>
	</div>
        <?php
        if (User::isAdmin()) {
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
        }
        ?>
	<div class="card">

		<div class="department-panel card-body">

<?php
$this->context->startPanel();
$this->context->addPanel('Users', 'users', 'User', $model);
$this->context->addPanel('SubDepartments', 'subDepartments', 'Department', $model);
$this->context->addPanel('TrainingSessions', 'trainingSessions', 'Session', $model /* ,null,true */);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>

	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
