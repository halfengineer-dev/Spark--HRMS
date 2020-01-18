<?php

/* @var $this yii\web\View */
/* @var $searchModel app\modules\todo\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'TODO'),
    'url' => [
        '/todo/task'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>

<div class="todo-task-index">

	<div class="wrapper">
		<div class="card">
<?=  \app\components\PageHeader::widget(); ?>
		
</div>
<div class="card">

			<div class="card-body">
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
		</div>
		</div>
	</div>
</div>
