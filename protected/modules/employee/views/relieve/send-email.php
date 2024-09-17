<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\employee\models\search\Template as TemplateSearch;
use app\components\grid\TGridView;

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Relieves'),
    'url' => [
        'index'
    ]
];

$this->params['breadcrumbs'][] = [
    'label' => $model,
    'url' => [
        'view',
        'id' => $model->id
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Send');
?>
<div class="wrapper">
	<div class=" card ">
		<div class="interview-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>

	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
    <?php
    $form = TActiveForm::begin([

        'id' => 'user-exit-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">

		<?php // echo $form->field($reply, 'emailAccount')->textInput() ?>
		 <?php echo $form->field($reply, 'emailAccount')->dropDownList($reply->getEmailList()) ?>
		<?php echo $form->field ( $reply, 'email' )->textInput ()?>
		<?php echo $form->field ( $reply, 'subject' )->textInput ()?>
		<?php echo  $form->field($reply, 'body')->widget ( TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ] ] );?>

	   <div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Send') , ['id'=> 'interview-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
					</div>
          

    <?php TActiveForm::end(); ?></div>

				<div class="col-md-6">
					<h2>Templates</h2><?php

    echo Html::a("+Add", Url::toRoute([
        'template/add'
    ]), [
        'class' => 'btn btn-primary'
    ]);

    $uId = $model->id;
    $eid = $reply->emailAccount;
    echo TGridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            // 'id',
            'title',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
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
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, [
                            'title' => Yii::t('app', 'view')
                        ]);
                    }
                ],
                'urlCreator' => function ($action, $model, $key, $index) use ($uId, $t, $eid) {
                    if ($action === 'view') {
                        $url = Url::toRoute([
                            '/' . $this->context->route,
                            'id' => $uId,
                            'eid' => $eid,
                            't' => $model->type_id,
                            'template_id' => $model->id
                        ]);
                        return $url;
                    }
                }
            ]
        ]
    ]);
    ?>
			</div>
			</div>
		</div>
	</div>
</div>