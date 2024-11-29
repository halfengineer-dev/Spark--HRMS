<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\finance\models\search\Expense $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'expense-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'expense-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'title',

            'amountCurrency',
            'day:date',
            'due_date:date',
            'check_id',
            [
                'attribute' => 'recurring_type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRecurringTypeTitle('recurring_type_id');
                }
            ],
            /* ['attribute' => 'bill_file','filter'=>$searchModel->getFileOptions(),
			'value' => function ($data) { return $data->getFileOptions($data->bill_file);  },],*/
            /* ['attribute' => 'check_file','filter'=>$searchModel->getFileOptions(),
			'value' => function ($data) { return $data->getFileOptions($data->check_file);  },],*/
            /* 'check_no',*/
            [
                'attribute' => 'vendor_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('vendor_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            /* [
			'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
			'value' => function ($data) { return $data->getStateBadge();  },],*/
            /* 'description:html',*/
            /* [
				'attribute' => 'company_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('company_id');  },
				],*/
             'created_on:datetime',
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

