<?php
use app\components\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\modules\pms\models\Invoice;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Invoice $searchModel
 */

?>

<div class="panel">
	<div class="panel-body position-relative">
		<div class="row mr0">
			<div class="col-md-12">
<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>
</div>
		</div>

		<div class="col-sm-12">
            <?php Pjax::begin(['id'=>'invoice-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
                <?php

                echo TGridView::widget([
                    'id' => 'invoice-ajax-grid-view',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'showFooter' => true,
                    'tableOptions' => [
                        'class' => 'table table-bordered'
                    ],
                    'footerRowOptions' => [
                        'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
                    ],
                    'columns' => [
                        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
                        'id',
                    /*     [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('project_id');
                            }
                        ], */
                        [
                            'attribute' => 'client_id',
                            'format' => 'raw',
                            'visible' => User::isAdmin(),
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('client_id');
                            },
                            'visible' => User::hasRankGreaterThan(10000)
                        ],
                        /* [
                            'attribute' => 'currency_type_id',
                            'filter' => isset($searchModel) ? $searchModel->getCurrencyOptions() : null,
                            'value' => function ($data) {
                                return $data->currency;
                            }
                        ], */
                            [
                                
                                'attribute' => 'amountCurrency',
                                'format' => 'raw',
                                'footer' => Invoice::getTotal($dataProvider->models, 'amountCurrency')
                            ],
                        'transaction',
                        /* 'gst',*/
                        [
                            'attribute' => 'type_id',
                            'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                            'value' => function ($data) {
                                return $data->getType();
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
                        'invoiced_on:date',
                        'paid_on:datetime',
                        /* 'description:html',*/
                        
                        /* 'milestone_id',*/
                        
                        /* 'company_id',*/
                         'created_on:datetime',
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->getRelatedDataLink('created_by_id');
                            }
                        ],

                        [
                            'class' => 'app\components\TActionColumn',
                            'header' => '<a>Actions</a>'
                        ]
                    ]
                ]);
                ?>
            <?php Pjax::end(); ?>
		</div>
	</div>
</div>
