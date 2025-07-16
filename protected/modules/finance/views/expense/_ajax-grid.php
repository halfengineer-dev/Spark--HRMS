<?php
use app\components\grid\TGridView;
use app\modules\finance\models\Expense;
use yii\helpers\Html;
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
        'id' => 'expense-grid-view',
        'dataProvider' => $dataProvider,
        'exportable' => true,
        'exportColumns' => Expense::getExportColumn(),
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
        ],
        'columns' => [
            'id',
            'title',
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'CGST',
                'value' => 'cgst'
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'SGST',
                'value' => 'sgst'
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'IGST',
                'value' => 'igst'
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'TDS',
                'value' => 'tds'
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->amount;
                }
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'Total Amount',
                'value' => function ($data) {
                    return $data->getTotalTaxAmount();
                }
            ],
            [
                'attribute' => 'currency_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCurrencyOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('currency_id');
                }
            ],
            'day:date',
            'due_date:date',
            'billing_date:date',
            'invoice_no',
            [
                'attribute' => 'check_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCheckOptions() : null,
                'value' => function ($data) {
                    return $data->check;
                }
            ],
            [
                'attribute' => 'bill_file',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getBillFileLink();
                }
            ],
            'check_no',
            [
                'attribute' => 'recurring_type_id',
                'filter' => isset($searchModel) ? $searchModel->getRecurringTypeOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRecurringTypeTitle('recurring_type_id');
                }
            ],
            [
                'attribute' => 'vendor_id',
                'filter' => isset($searchModel) ? $searchModel->getVendorOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('vendor_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
                                            /* 'description:html',*/
                                            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
