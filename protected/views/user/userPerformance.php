<?php
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;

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
    'enableRowClick' => false,
    'dataProvider' => new ArrayDataProvider([
        'allModels' => $items,
        'pagination' => [
            'pageSize' => 10
        ]
    ])
]);
?>



</div>



	</div>

</div>


