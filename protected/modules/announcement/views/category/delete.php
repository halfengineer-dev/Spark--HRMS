<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\Category */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Announcements'), 'url' => ['/announcement']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">
	<div class="category-view card-body">
		<h4 class="text-red">Are you sure you want to delete this item? All related data is deleted</h4>
		<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'category-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            /*'title',*/
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            'updated_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>



<?php 
$form = TActiveForm::begin([
					
						'id'	=> 'category-form',
						'options'=>[
							'class'=>'row'
						]
						]);?>
						<div class="col-md-12">
						<?php echo $form->errorSummary($model);?>
					</div>
		<div class="col-md-12 text-center mt-2">
			<?= Html::submitButton('Confirm', ['id'=> 'category-form-submit','class' =>'btn btn-success']) ?>
   		 </div>
	

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class="card">
				<div class="card-body">
					<div
						class="category-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Posts', 'posts', 'Post',$model /*,null,true*/);
	$this->context->addPanel('Activities', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
