<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Profile $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_profile-grid"])?>
<?php Pjax::begin(['id'=>'profile-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'profile-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],

            'id',
            'full_name',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'filter' => isset($searchModel)?$searchModel->getDesignationOptions():null,
                'value' => function ($data) {
                return  isset($data->currentPackage)? $data->currentPackage->designation : '';
                
                }
            ],
            /* 'job_description:html',*/
            'joining_date:date',
             'emp_code',
             [
                 'label' => 'Account Number',
                 'format' => 'raw',
                 'value' => function ($data) {
                 return  isset($data->getActiveBank()->account)? $data->getActiveBank()->account : '' ;
                  }
             ],
            /* 'profile_image',*/
            'contact_no',
            /* 'private_email:email',*/
            'date_of_birth:date',
           /* ['attribute' => 'gender_type_id','filter'=>isset($searchModel)?$searchModel->getGenderTypeOptions():null,
			'value' => function ($data) { return $data->getGenderType();  },],
            ['attribute' => 'matrial_type_id','filter'=>isset($searchModel)?$searchModel->getMatrialTypeOptions():null,
			'value' => function ($data) { return $data->getMatrialType();  },],*/
            /* 'notice_period_days',*/
            /* 'exit_date:date',*/
            /* 'alternate_contact',*/
            /* 'time_tracking_required',*/
            /* 'working_in_night_shift:boolean',*/
            /* 'working_hours',*/
            /* 'resume_id',*/
            /* ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },],*/
             [
			'attribute' => 'state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
			'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                return $data->getRelatedDataLink('company_id');
                }
            ],
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
$('#bulk_delete_profile-grid').click(function(e) {
	e.preventDefault();
	 var keys = $('#profile-grid-view').yiiGridView('getSelectedRows');

	 if ( keys != '' ) {
		var ok = confirm("Do you really want to delete these items?");

		if( ok ) {
			$.ajax({
				url  : '<?php echo Url::toRoute(['profile/mass','action'=>'delete','model'=>get_class($searchModel)])?>', 
				type : "POST",
				data : {
					ids : keys,
				},
				success : function( response ) {
					if ( response.status == "OK" ) {
						 $.pjax.reload({container: '#profile-pjax-grid'});
					}
				}
		     });
		}
	 } else {
		alert('Please select items to delete');
	 }
});

</script>

