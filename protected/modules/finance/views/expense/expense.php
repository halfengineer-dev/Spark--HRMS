<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Expense */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Expenses'),
    'url' => [
        'index'
    ]
];
?>
<div class="wrapper">
	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper('Select Vendor'); ?>
                        </header>
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'vendor',
        'options' => [
            'class' => 'row'
        ],
        'action' => Url::current([
            'q' => $q
        ]),
        'method' => 'get'
    ]);
    ?>
    <div class="col-md-6 offset-md-3">
        <?php echo Html::textInput('q' , $q)?>
       <div id="suggesstion-box"></div>
			</div>
			<div class="form-group text-center">
         <?= Html::submitButton(Yii::t('app', 'Search') , ['id'=> 'vendor-form-submit','class' =>'btn btn-success']) ?>
    </div>
    <?php TActiveForm::end(); ?>
 <?php
echo TGridView::widget([
    'id' => 'vendor-grid-view',
    'dataProvider' => $dataProvider,
    'filterModel' => null,
    'tableOptions' => [
        'class' => 'table table-bordered'
    ],
    'columns' => [

        'id',
        'title',
        'full_name',
        'contact_no',
        'bank_account',
        [
            'attribute' => 'type_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('type_id');
            }
        ],
        [
            'attribute' => 'state_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getStateBadge();
            }
        ],
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
            }
        ],
        [
            'class' => 'app\components\TActionColumn',
            'header' => '<a>Actions</a>',
            'template' => '{select}',
            'buttons' => [
                'select' => function ($url, $model, $key) use ($id) {
                    $url = Url::toRoute([
                        '/finance/expense/transaction',
                        'id' => $id,
                        'vendor_id' => $model->id
                    ]);
                    return Html::a('<span class="fa fa-check"></span>Select', $url, [
                        'class' => 'btn btn-success'
                    ]);
                }
            ]
        ]
    ]
]);
?>
</div>
	</div>
</div>