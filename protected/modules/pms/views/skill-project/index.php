<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\SkillProject */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Skill Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
		<div class="card">
				<div class="skill-project-index">
				<?=  \app\components\PageHeader::widget(); ?>
				 </div>

		</div>
		<div class="card ">
			<div class="card-body">
				<div class="content-section clearfix">
					<header class="card-header head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>


