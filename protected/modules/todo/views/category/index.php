<?php


/* @var $this yii\web\View */
/* @var $searchModel app\modules\todo\models\search\Category */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'TODO'), 'url' => ['/todo/task']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="card">
	<?=  \app\components\PageHeader::widget(); ?>
</div>
<div class="todo-index">
	<div class="content-section clearfix card">
	    <?php  echo $this->render('_form', ['model' => $model]); ?>
	</div>

	<div class="card">
			<div class="card-body">
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
		</div>
		</div>
	
</div>
</div>