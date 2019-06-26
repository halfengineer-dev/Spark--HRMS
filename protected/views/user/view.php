<?php
use app\base\TPageHeader;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\User */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="panel">
<?php

echo TPageHeader::widget([
    'model' => $model
]);
?>
</div>

		<div class="panel panel-body widget light-widget ">
			<div class="user-view panel-body">
				<div class="row">



					<div class="col-md-2 pr0">
						<div class="profileimage">
							<img id="profile_file" class="profile-pic"
								src="/yii2-base-admin-panel-api-578/themes/newBase/img/default.png"
								alt="">
						
					
			<?php

if (! empty($model->profile_file)) {
    ?>
				<?php
    echo Html::img($model->getImageUrl(), [
        'class' => 'img-responsive',
        'alt' => $model,
        'width' => '200',
        'height' => '200'
    ])?><br /> <br />
					<p>
        			<?=Html::a('Download image ', $model->imageUrl, ['class' => 'btn btn-success'])?>
   			 	</p>
   			 	
   			 	<?php }?>
   			 	</div>
   			 	</div>
				<div class="col-md-10">	 

    <?php

    echo \app\components\TDetailView::widget([
        'model' => $model,

        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'full_name',
            'email:email',
            /*'password',
            'date_of_birth:date',
								'gender',
								'about_me',
								'contact_no',
								'address',
								'latitude',
								'longitude',
								'city',
								'country',
								'zipcode',
								'language',
								'profile_file',
								'tos:boolean',*/

								[
                'attribute' => 'role_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('role_id')
            ],
            
           
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            
            ], */
								 [
                'attribute' => 'type_id',
                'label' => 'Department',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            'last_visit_time:datetime',
            'last_action_time:datetime',
            'last_password_change:datetime',
            // 'login_error_count',
            /* 'activation_key', */
            // 'timezone',
            'created_on:datetime',
            'updated_on:datetime'
            /*
         * [
         * 'attribute' => 'created_by_id',
         * 'format' => 'raw',
         * 'value' => $model->getRelatedDataLink ( 'created_by_id' )
         * ]
         */
        ]
    ])?>
		
				</div>



			</div>
			

</div>
</div>

<div class=" panel ">
			<div class="row">
				<div class="col-sm-12">
								<?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions(),
        'visible' => User::isAdmin()
    ]);
    ?>
				</div>
			</div>
</div>
			<div class=" panel ">
				<div class=" panel-body ">
<?php
$this->context->startPanel();

$this->context->addPanel('Feeds', 'feeds', 'Feed', $model);
if (User::isAdmin()) {
    $this->context->addPanel('Pages', 'pages', 'Page', $model);
}
$this->context->addPanel('Projects', 'Projects', 'Project', $model);
$this->context->addPanel('Tasks', 'tasks', 'Task', $model);
$this->context->addPanel('LoginHistories', 'loginHistories', 'LoginHistory', $model);
$this->context->addPanel('Comments', 'comments', 'Comment', $model);
$this->context->endPanel();
?>
</div>
			</div>
			<div class=" panel ">

				<?php echo  \app\modules\comment\widgets\CommentsWidget::widget(['model'=>$model]); ?>


			</div>
		</div>

