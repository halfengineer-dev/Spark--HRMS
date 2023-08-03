<?php

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">

		<div class="task-create">
	<?=  \app\components\PageHeader::widget(["model"=>$model->project]); ?>
</div>

	</div>
	<div class="row">
		<div class="col-md-12">
		       <?php

        if ($model->milestone && $model->milestone->isDelayed()) {
            ?>
		       <div class="alert alert-danger"
				style="text-align: center; color: red;">
				<h3>Milestone OVERDUE</h3>
				<p>The Actual Time taken is greater than Estimated Time and so new
					task not allowed</p>
			</div>
		   <?php }?>
           </div>
	</div>
	<div class="content-section clearfix card">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


