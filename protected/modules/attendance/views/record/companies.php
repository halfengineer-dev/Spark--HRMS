<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\attendance\models\search\Record */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Records'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="user-index">
		<div class="panel">
			
				<div
					class="record-index">

<?=  \app\components\PageHeader::widget(); ?>

  </div>
			
		</div>
		<div class="panel panel-margin">
			<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			<div class="panel-body">
				<div class="content-section clearfix attendance-record">

		<?php echo $this->render('_companies', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel,'model' => $model]); ?>
</div>
			</div>
		</div>
	</div>

</div>

