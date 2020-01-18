<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;
/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Type */

/*$this->title =  $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class="card">
		<div class="type-view card-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>

		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'type-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'title',
            
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>
</div>
</div>


<div class="card">

		<?php				echo UserAction::widget ( [
						'model' => $model,
						'attribute' => 'state_id',
						'states' => $model->getStateOptions ()
				] );
				?>

</div>
 


	<div class="card">
				<div class="card-body">
					<div
						class="type-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);
$this->context->endPanel();
?>
				</div>
				</div>
			</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	
</div>
