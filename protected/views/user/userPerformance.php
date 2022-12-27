<?php
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\Team;

?>
<?php
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Performance'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Performance Summary');

?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Performance Summary');?> </header>
		<div class="task-index card-body">
		
<?php
echo TGridView::widget([
    'id' => 'export-grid-view',
    'summary' => false,
    'enableRowClick' => false,
    'dataProvider' => new ArrayDataProvider([
        'allModels' => $items,
        'pagination' => [
            'pageSize' => 20
        ]
    ])
]);
?>


 <?php
$searchModel = new ProjectSearch();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->query->andWhere([
    'in',
    't.id',
    Team::myProjects($user->id)
]);
?>
 <?php
echo $this->render('@app/modules/pms/views/project/projects', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel,
    'user' => $user
]);
?>
 

</div>



	</div>

</div>


