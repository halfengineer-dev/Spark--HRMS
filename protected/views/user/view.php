<?php
use app\components\useraction\UserAction;
use app\models\User;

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

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>
</div>


	<div class="content-section clearfix panel">

		<div class="panel panel-body widget light-widget ">
			<div class="user-view panel-body">

    <?php
    
    echo \app\components\TDetailView::widget([
        'model' => $model,
        
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            //'full_name',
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
                'format' => 'html',
                'value' => $model->getRoleOptions($model->role_id)
            ],
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            
            ], */
								/* [
										'attribute' => 'type_id',
										'value' => $model->getType ()
								], */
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

		<div class=" panel ">
			<div class=" panel-body ">
<?php
$this->context->startPanel();
if (User::isAdmin()) {
    $this->context->addPanel('EmailAccounts', 'emailAccounts', 'EmailAccount', $model);
    $this->context->addPanel('EmailAccountRules', 'emailAccountRules', 'EmailAccountRule', $model);
    $this->context->addPanel('Pages', 'pages', 'Page', $model);
    $this->context->addPanel('Rules', 'rules', 'Rule', $model);
    $this->context->addPanel('Companies', 'companies', 'Company', $model);
}
$this->context->addPanel('Projects', 'Projects', 'Project', $model);
$this->context->addPanel('Interviews', 'interviews', 'Interview', $model);
$this->context->addPanel('Feedbacks', 'feedbacks', 'Feedback', $model);
$this->context->addPanel('OfferLetters', 'offerLetters', 'OfferLetter', $model);
$this->context->addPanel('Templates', 'templates', 'Template', $model);
$this->context->addPanel('LoginHistories', 'loginHistories', 'LoginHistory', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model);
$this->context->addPanel('Comments', 'comments', 'Comment', $model);
$this->context->endPanel();
?>
</div>
		</div>
		<div class=" panel ">
			<div class=" panel-body ">
				<?php echo  \app\modules\comment\widgets\CommentsWidget::widget(['model'=>$model]); ?>

		</div>
		</div>
	</div>
</div>