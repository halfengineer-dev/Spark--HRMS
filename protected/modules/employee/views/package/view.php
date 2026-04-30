<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\payroll\models\SettingsForm;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Package */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Packages'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
    <div class="card">

        <div class="package-view">
            <?php echo \app\components\PageHeader::widget(['model' => $model]); ?>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2> Annual Package CTC:
                <?php
                echo Yii::$app->formatter->asCurrency($model->ctc * 12, 'INR');
                ?>
            </h2>
            <b>All the details below are per month basis.</b>
            <?php
            echo \app\components\TDetailView::widget([
                'id' => 'package-detail-view',
                'model' => $model,
                'attributes' => [
                    'id',
                    [
                        'attribute' => 'employee_id',
                        'format' => 'raw',
                        'value' => $model->getRelatedDataLink('employee_id')
                    ],
                    'designation',
                    'basic',
                    'hra',

                    'others',
                    'pt',
                    'conveyance_allowance',
                    'tds',
                    'medical',
                    [
                        'attribute' => 'meal_benefits',
                        'visible' => (new SettingsForm())->enable_meal
                    ],
                    'loyalty_bonus',
                    'gross',
                    'insurance',
                    'gratuity',
                    'totalDeductions',
                    'ctc',
                    'inHand',
                    'pf',
                    'employer_pf',
                    'esi',
                    'employer_esi',
                    'stipend:boolean',
                    'night_shift_allowance:boolean',
                    [
                        'attribute' => 'type_id',
                        'value' => function ($data) {
                            return $data->getType();
                        }
                    ],
                    'effective_from_date:date',
                    'lock_date:date',
                    'next_review_date:date',
                    [
                        'attribute' => 'created_by_id',
                        'format' => 'raw',
                        'value' => $model->getRelatedDataLink('created_by_id')
                    ],

                    'created_on:datetime'
                    /*
                     * [
                     * 'attribute' => 'type_id',
                     * 'value' => $model->getType(),
                     * ],
                     */
                    /*
                     * [
                     * 'attribute' => 'state_id',
                     * 'format'=>'raw',
                     * 'value' => $model->getStateBadge(),],
                     */
                    /*
                     * [
                     * 'attribute' => 'type_id',
                     * 'value' => $model->getType(),
                     * ],
                     *
                     */
                ]
            ]) ?>

            <?php
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
            ?>
        </div>
    </div>
    <?php if (User::hasAccess(5000, 'HR')) { ?>
        <div class="card">
            <div class="card-body">
                <div class="package-panel">

                    <?php
                    $this->context->startPanel();
                    $this->context->addPanel('Previous', 'previousAll', 'Package', $model /* ,null,true */);
                    $this->context->addPanel('Increment Document', 'documents', 'Document', $model, null, false);
                    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
                    $this->context->endPanel();
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php echo CommentsWidget::widget(['model' => $model]); ?>

</div>