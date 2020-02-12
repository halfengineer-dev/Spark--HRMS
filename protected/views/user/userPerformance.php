<?php
use app\components\TActiveForm;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\bootstrap\Tabs;
use app\base\TDashboard;
use app\base\BasePageHeader;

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
echo GridView::widget([
    'id' => 'export-grid-view',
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


