<?php
use yii\helpers\Url;
use yii\helpers\Html;
use app\components\grid\TGridView;
use app\modules\pms\models\search\Template as TemplateSearch;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */

/*
 * $this->title = Yii::t('app', 'Update {modelClass}: ', [
 * 'modelClass' => 'Agreement',
 * ]) . ' ' . $model->title;
 */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Agreements'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $model->title,
    'url' => [
        'view',
        'id' => $model->id
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class="card">
		<div class="agreement-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>

	<div class="row">
		<div class="col-md-8">
			<div class="content-section clearfix card">
		<?= $this->render ( '_update', [ 'model' => $model ] )?></div>
		</div>
		<div class="col-md-4">

			<div class="row">
				<div class="col-md-12">
					<h2>Templates</h2><?php

    echo Html::a("+Add", Url::toRoute([
        'template/add',
        'type' => $type
    ]), [
        'class' => 'btn btn-primary'
    ]);

    $searchModel = new TemplateSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    $dataProvider->query->andWhere([
        'type_id' => $type
    ]);

    $uId = $model->id;
    echo TGridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            // 'id',
            'title',
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],

            [

                'class' => 'yii\grid\ActionColumn',
                'header' => 'Actions',
                'headerOptions' => [
                    'style' => 'color:#337ab7'
                ],
                'template' => '{view}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<span class="fa fa-edit"></span>', $url, [
                            'title' => Yii::t('app', 'Edit'),
                            'class' => 'btn btn-info  p-1'
                        ]);
                    }
                ],
                'urlCreator' => function ($action, $model, $key, $index) use ($uId, $type) {
                    if ($action === 'view') {
                        $url = Url::toRoute([
                            '/' . $this->context->route,
                            'id' => $uId,
                            't' => $model->id,
                            'type' => $type
                        ]);
                        return $url;
                    }
                }
            ]
        ]
    ]);
    ?></div>
			</div>
		</div>
	</div>
</div>
