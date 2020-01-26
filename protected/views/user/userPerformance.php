<?php
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Url;

?>
<?php

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Performance'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Summary');
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<header class="card-header head-border">
		<?php echo Yii::t('app','Performance Summary ');?>
		<a href="<?php echo Url::toRoute(['user/summary','export'=>true])?>"></a>

			</header>
			<div class="task-index card-body">
				
				<?php
    echo GridView::widget([
        'id' => 'export-grid-view',
        'dataProvider' => new ArrayDataProvider([
            'allModels' => $items
        ])
    ]);
    ?>
			</div>

		</div>

	</div>
</div>
