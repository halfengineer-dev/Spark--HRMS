<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\base\BasePageHeader;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\training\models\search\Session $searchModel
 */
?>
<div class="wrapper">
	<div class="card">

		<div class="platform-view">
				<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div id="success-message" class="alert alert-info "
		style="display: none;">
		<div class="flash-success alert-link">Team Updated</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="team-index"></div>

<?php Pjax::begin(['id'=>'team-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    echo TGridView::widget([
        'id' => 'team-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'enableRowClick' => false,
        'columns' => [
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::hasRankGreaterThan('1000')
            ],
            'id',
            [
                'label' => 'Full Name',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->full_name . '  [' . $data->department . '] ' . $data->getPresent();
                }
            ],
            [
                'attribute' => 'type_id',
                'label' => 'Department',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'value' => function ($data) {
                    return $data->department;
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
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{reassign}',
                'buttons' => [
                    'reassign' => function ($url, $model, $key) {
                        $options = [
                            'title' => Yii::t('yii', 'View'),
                            'aria-label' => Yii::t('yii', 'View'),
                            'data-pjax' => '0',
                            'class' => 'btn btn-success'
                        ];
                        return Html::a('<span class="glyphicon glyphicon-share-alt"></span> Reassign', Url::toRoute([
                            'request/reassign',
                            'id' => Yii::$app->request->get('id'),
                            'assign_to_id' => $model->id
                        ]), $options);
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
	</div>
</div>
<script> 
$('#bulk_delete_team-grid').click(function(e) {
	 e.preventDefault();
	 var keys = $('#team-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['/pms/project/assign','id'=>$model->id])?>', 
				type : "POST",
				data : {
					'Team[ids]' : keys,
				},
				success : function( response ) {
					console.log(response);
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#team-pjax-grid'});
						 $("#success-message").show(); 
					}
				}
		     });
	 } else {
		alert('Please select Team ');
	 }
});

</script>



