<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\employee\models\search\Gratuity */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Gratuity'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="card">
		<div class="gratuity-index">
				<?=\app\components\PageHeader::widget(['title' => 'Gratuity']);?>
			</div>

	</div>
	<div class="card">
		<header class="card-header">
			  <?php

    echo strtoupper(Yii::$app->controller->action->id);
    ?>
			</header>
		<div class="card-body">
			<div class="content-section clearfix">
			
					<?php

    echo $this->render('_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);
    ?>
				</div>
		</div>
	</div>
</div>

