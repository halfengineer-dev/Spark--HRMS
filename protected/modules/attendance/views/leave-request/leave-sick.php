<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\LeaveRequest $searchModel
 */

?>
<div class="card">
	<div class="card-body">

		<div class="row mr0">
			<div class="col-sm-12 ">
				<br>
				<ul class="pull-right btn-group list-inline">
					<li>
			<?php

if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], isset($menu['htmlOptions']) ? $menu['htmlOptions'] : null);
?>				</li>
				</ul>
			</div>
		</div>
		<div class="col-sm-12">
<?php Pjax::begin(['id'=>'leave-request-pjax-ajax-grid', 'enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'leave-request-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showToolbar' => false,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'start_date',
                'format' => 'raw',
                'value' => function ($data) {
                    return str_replace(',', ', ', $data->start_date);
                }
            ],
            [
                'header' => "<a> No. of Days </a>",
                'value' => function ($data) {
                    return $data->getDays();
                }
            ],
            /* [
                'attribute' => 'is_sick',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->record->getIsSick();
                }
                ], */
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
//             'is_halfday:boolean',
//             'is_shortleave:boolean',
            'created_on:datetime',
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
