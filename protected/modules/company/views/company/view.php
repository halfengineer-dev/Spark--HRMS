<?php
use app\base\BasePageHeader;
use app\components\profileimage\ProfileImage;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\company\models\Company */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        '/company'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Companies'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="company-view">
         <?php echo BasePageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-2">
               <?php
            echo Html::img($model->getImageUrl(), [
                'class' => 'img-responsive',
                'alt' => $model,
                'width' => '200',
                'height' => '200'
            ])?><br /> <br />

					<div class="card card-profile-img">
					
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/company/company/image-upload']]) ?>
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/company/company/image-upload'],'isWebCam' => true]) ?>
         	    </div>
				</div>
				<div class="col-md-10">
               <?php

            echo \app\components\TDetailView::widget([
                'id' => 'company-detail-view',
                'model' => $model,
                'attributes' => [
                    'id',
                         /*'title',*/
                         'legal_name',
                    // 'logo_file',
                    'address',
                    'country',

                    [
                        'attribute' => 'type_id',
                        'value' => $model->getType()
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
			<div class="company-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Identities', 'entities', 'Identity', $model /* ,null,true */);
            $this->context->addPanel('Banks', 'banks', 'Bank', $model /* ,null,true */);   
            $this->context->addPanel('Health Policies', 'policies', 'GroupHealthPolicy', $model /* ,null,true */);
            $this->context->addPanel('Branches', 'branches', 'Branch', $model /* ,null,true */);
            $this->context->addPanel('Contacts', 'contacts', 'Contact', $model /* ,null,true */);
            $this->context->addPanel('EmployeeProfiles', 'employeeProfiles', 'Profile', $model /* ,null,true */);
            $this->context->addPanel('FinanceExpenses', 'financeExpenses', 'Expense', $model /* ,null,true */);
            $this->context->addPanel('FinanceIncomes', 'financeIncomes', 'Income', $model /* ,null,true */);
            $this->context->addPanel('FinanceProjections', 'financeProjections', 'Projection', $model /* ,null,true */);
            $this->context->addPanel('PmsClients', 'pmsClients', 'Client', $model /* ,null,true */);
            $this->context->addPanel('PmsProjects', 'pmsProjects', 'Project', $model /* ,null,true */);
            $this->context->addPanel('AssetDevices', 'assetDevices', 'Device', $model /* ,null,true */);
            $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
   <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>