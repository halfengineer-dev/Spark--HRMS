<?php
use app\base\BasePageHeader;
use app\components\TProgress;
use app\components\widgets\WorldClock;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\mailer\widgets\CampaignSelect;
use app\modules\mailer\widgets\ContactGroupSelect;
use app\modules\workflow\widgets\UserAction;
use kartik\rating\StarRating;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Client */

/* $this->title = $model->label() .' : ' . $model->name; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Clients'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="client-view ">
    			<?php

    echo BasePageHeader::widget([
        'model' => $model,
        'extra' => $model->getRatingBadge()
    ]);
    ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-8">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'client-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'name',
            [
                'attribute' => 'email',
                'format' => 'email',
                'value' => $model->email,
                'visible' => User::isAdmin()
            ],
            'phone:clickToCall',
           /*  [
                'attribute' => 'phone',
                'format' => 'raw',
                'value' => $model->phone,
                'visible' => User::isAdmin()
            ], */
            [
                'attribute' => 'alternate_email',
                'format' => 'email',
                'value' => $model->alternate_email,
                'visible' => User::isAdmin()
            ],
            'company_name',
            'skype_id',
            'address',
            'country',
            [
                'attribute' => 'rating',
                'format' => 'raw',
                'value' => StarRating::widget([
                    'name' => 'rating_id',
                    'value' => $model->rating_id,
                    'pluginOptions' => [
                        'disabled' => true,
                        'showClear' => false,
                        'size' => 'sm',
                        'stars' => 5,
                        'min' => 0,
                        'max' => 5,
                        'starCaptions' => $model->getRatingOptions()
                    ]
                ])
            ],
            [
                'attribute' => 'amount',
                'format' => 'raw',
                'value' => $model->getTotalSpendFormatted()
            ],
            [
                'attribute' => 'total_time',
                'format' => 'raw',
                'value' => $model->getTotalHoursFormatted()
            ],
            [
                'attribute' => 'pending',
                'format' => 'raw',
                'value' => $model->getTotalPendingFormatted()
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'created_on:datetime'
        ]
    ])?>
    </div>
				<div class="col-md-4">
                <?php
                echo CampaignSelect::widget([
                    'contact' => $model->getMailerContact()
                ])?>
                <?php
                echo ContactGroupSelect::widget([
                    'contact' => $model->getMailerContact()
                ])?>
                <?php

                echo WorldClock::widget([
                    'countries' => [
                        $model->getCountry()
                    ]
                ]);
                ?>
                </div>
			</div>
			<div class="row">
				<div class="col-md-6">



					<label class="mt-20">Progress (<?php echo $model->progress; ?>)</label>
					
                	 <?php
                echo TProgress::widget([
                    'percent' => $model->progress
                ]);
                ?>
                </div>
				<div class="col-md-6">
					<label class="mt-20">Performance (<?php echo $model->performance; ?>)</label>
					<div class="w3-light-grey">
                    	 <?php
                    echo TProgress::widget([
                        'percent' => $model->performance
                    ]);
                    ?>
    				</div>
				</div>
			</div>
		</div>
	</div>
	<div class="card">
		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>



	<div class="card">
		<div class="card-body">
			<div class="client-panel">

<?php
$this->context->startPanel();
$this->context->addPanelUrl('Invoices [' . $model->getInvoices()
    ->count() . ']', Url::toRoute([
    'invoice/client',
    'id' => $model->id
]));
$this->context->addPanelUrl('Projects [' . $model->getProjects()
    ->count() . ']', Url::toRoute([
    'project/client',
    'id' => $model->id
]));
// $this->context->addPanel('Agreements', 'agreements', 'Agreement', $model /* ,null,true */);
$this->context->addPanel('Leads', 'leads', 'Lead', $model /* ,null,true */);
// $this->context->addPanel('Invoices', 'invoices', 'Invoice', $model /* ,null,true */);
// $this->context->addPanel('Projects', 'projects', 'Project', $model /* ,null,true */);
$this->context->addPanel('Emails', 'inboxEmails', 'Email', $model /* ,null,true */);
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
$this->context->addPanel('Messages', 'messages', 'Message', $model);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>
<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>

</div>
