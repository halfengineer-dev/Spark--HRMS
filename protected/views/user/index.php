<?php

use app\base\TPageHeader;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\User */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
<div class="user-index">
<div class="panel">
<?=  TPageHeader::widget(); ?>
</div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    

		<div class="panel panel-body">
			<header class="panel-heading head-border ">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
	</div>
</div>

