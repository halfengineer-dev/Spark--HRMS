<?php

use app\components\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;

use app\models\User;

use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Profile $searchModel
 */

?>
<?php if (User::isAdmin()) echo Html::a('','#',['class'=>'multiple-delete glyphicon glyphicon-trash','id'=>"bulk_delete_profile-grid"])?>
<?php Pjax::begin(['id'=>'profile-pjax-grid']); ?>
    <?php echo TGridView::widget([
    	'id' => 'profile-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions'=>['class'=>'table table-bordered'],
        'columns' => [
           // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
           [ 
								'name' => 'check',
								'class' => 'yii\grid\CheckboxColumn',
								'visible' => User::isAdmin () 
						],

            'id',
            'full_name',
            /* 'offered_designation',*/
            /* 'job_description:html',*/
            'joining_date:date',
            /* 'emp_id',*/
            /* 'profile_image',*/
            'contact_no',
            /* 'private_email_id:email',*/
            'date_of_birth:date',
            ['attribute' => 'gender_type_id','filter'=>isset($searchModel)?$searchModel->getGenderTypeOptions():null,
			'value' => function ($data) { return $data->getGenderType();  },],
            [
			'attribute' => 'matrial_state_id','format'=>'raw','filter'=>isset($searchModel)?$searchModel->getStateOptions():null,
			'value' => function ($data) { return $data->getStateBadge();  },],
            'notice_period_days',
            /* 'exit_date:date',*/
            /* 'alternate_contact',*/
            /* 'time_tracking_required',*/
            /* 'in_night_shift:boolean',*/
            /* 'working_hours',*/
            /* 'resume_id',*/
            /* 'created_on:datetime',*/
            /* [
				'attribute' => 'company_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('company_id');  },
				],*/
            /* [
				'attribute' => 'create_user_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('create_user_id');  },
				],*/

            ['class' => 'app\components\TActionColumn','header'=>'<a>Actions</a>'],
        ],
    ]); ?>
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

