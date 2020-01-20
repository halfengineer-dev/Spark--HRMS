<?php



/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Category */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'TODO'), 'url' => ['/todo/task']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="category-create">
			<?=  \app\components\PageHeader::widget(); ?>
		</div>

	</div>

	<div class="content-section clearfix">

		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>


