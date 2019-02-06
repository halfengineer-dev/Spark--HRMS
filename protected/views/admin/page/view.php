<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TRichTextEditorInline;
use app\modules\comment\widgets\CommentsWidget;


/* @var $this yii\web\View */
/* @var $model app\models\Page */

/*$this->title =  $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>
<div class="wrapper">
	<div class=" panel ">

		<div
			class="project-invoice-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
 <?php echo \app\components\TDetailView::widget([
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
            [ 
					'attribute' => 'state_id',
					'format' => 'raw',
					'value' => $model->getStateBadge () 
			],
            [
			'attribute' => 'type_id', 
			'value' => $model->getType(), 	
			],
            'created_on:datetime',
            'updated_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ;
				
				TRichTextEditorInline::begin ( [ 
						'preset' => 'full',
						'id' => 'page-' . $model->id,
						'saveUrl' => $model->getUrl ( 'save' ) 
				] );		
				echo $model->description;
				
				TRichTextEditorInline::end ();
				?>


<?php  ?>

		</div>
</div>
 
	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>

