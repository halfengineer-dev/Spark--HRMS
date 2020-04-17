<?php

use app\base\TPageHeader;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\UserStatus */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'User Status'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="card">
		<div class="user-status-index">
			<?=  TPageHeader::widget(["title" => "User Status List : " . $date]); ?>
		</div>
		
	</div>
	<div class="card">
		<header class="card-header"><?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<div class="content-section">
				<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
			</div>
		</div>
	</div>
</div>


