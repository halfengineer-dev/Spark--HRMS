<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\company\models\search\Company $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_company-grid"])?>
<?php Pjax::begin(['id'=>'company-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'company-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            [
                'attribute' => 'logo_file',
                'format' => 'image',
                'value' => function ($data) {
                    return $data->getImageUrl(true);
                }
            ],
            'title',
            'legal_name',
            /* 'address',*/
            /* 'country',*/
            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'projectsCount',
                'value' => function ($data) {
                    return $data->getProjectsCount();
                },
                'visible' => User::isAdmin()
            ],
            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'clientsCount',
                'value' => function ($data) {
                    return $data->getClientsCount();
                },
                'visible' => User::isAdmin()
            ],
            [
                'class' => 'app\components\app\components\grid\TSumColumn',
                'attribute' => 'financeBalance',
                'value' => function ($data) {
                    return $data->getFinanceBalance();
                },
                'visible' => User::isAdmin()
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/
            'created_on:datetime',

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_company-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#company-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['company/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#company-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

