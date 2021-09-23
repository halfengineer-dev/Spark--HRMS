<?php
use app\components\useraction\UserAction;
use app\base\TPageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\EmailQueue */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Email Queues'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="email-queue-view">
			<?php echo TPageHeader::widget(['model'=>$model]); ?>

		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="email-queue">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'email-queue-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'subject',
            'from_email:email',
            'to_email:email',
            'date_sent:datetime',
            'date_published:datetime',
            'last_attempt:datetime',
            'attempts',
            'email_account_id',
           /*  [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            'model_id',
            'model_type'
        ]
    ])?>


		</div>
		</div>

	</div>	
<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

	<div class="card">
		<div class="card-body">

			<iframe src="<?php echo $model->getUrl('show')?>" width="100%"
				height="600px"></iframe>
		</div>

	</div>
	<div class="card">
		<div class="card-body">
			<div class="project-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);

$this->context->addPanel('Emails', 'toEmails', 'EmailQueue', $model);
$this->context->endPanel();
?>
</div>

		</div>

	</div>
</div>
