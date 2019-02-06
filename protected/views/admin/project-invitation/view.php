<?php
use app\components\useraction\UserAction;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\ProjectInvitation;
use app\modules\comment\widgets\CommentsWidget;

/* @var $this yii\web\View */
/* @var $model app\models\Invitation */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Invitations'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">
		<div class="invitation-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('success')?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('error')?>
</div>
<?php endif; ?>



	<div class=" panel ">
		<div class=" panel-body ">
    <?php
    echo \app\components\TDetailView::widget([
        'id' => 'project-invitation-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            // 'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id')
            ],
            // 'email:email',
            [
                'attribute' => 'role_id',
                'format' => 'raw',
                'value' => $model->getRole()
            ],
            'create_time:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
<?php  //echo $model->message ?>


		<?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions(),
        'allowed' => $model->getAllowedStateOptions(),
        'style' => 'button-action'
    ]);?>

		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
