<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Response */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Responses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="response-create">
		<?=  \app\components\PageHeader::widget(); ?>
	</div>

	</div>

	<div class="content-section  card">
		<div class="card-body">
	<?php if( isset($question) && $question->closed() ){?>
 				
 					<div class="alert alert-success">
				<div class="flash-success">
							<?php echo Yii::t('app','Sorry, poll is closed. You cannot change your answer now.')?>
						</div>
			</div>
				
 				<?php }else{?>
		<?= $this->render ( '_form', [ 'model' => $model,'question' => $question ] )?></div>
		<?php }?>
	</div>

</div>


