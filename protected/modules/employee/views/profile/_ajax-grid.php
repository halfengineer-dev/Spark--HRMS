<?php

use app\components\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Profile $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'profile-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php echo TGridView::widget([
    	'id' => 'profile-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions'=>['class'=>'table table-bordered'],
        'columns' => [
           // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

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

