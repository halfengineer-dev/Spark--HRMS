<?php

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
	  <div class="project-index">
       <div class=" panel panel-info ">
         <div class=" panel-heading "><?=  \app\components\PageHeader::widget(); ?> </div>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	
	
		
					<div class="panel-body">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> 
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
   </div>
		
</div>
</div>
</div>
</div>