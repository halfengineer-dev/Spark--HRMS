<?php
/**
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => ['index']
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Yearly Summary Report');

$selectedYear = isset($year) ? $year : date('Y');
?>
<div class="wrapper">
    <!-- Navigation Tabs Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 pb-2 d-flex flex-wrap justify-content-between align-items-center">
            <ul class="nav nav-pills mb-2 mb-md-0">
                <li class="nav-item">
                    <a class="nav-link text-dark font-weight-bold" href="<?= Url::toRoute(['index']) ?>">
                        <i class="fa fa-calendar-check-o mr-1"></i> Daily Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark font-weight-bold" href="<?= Url::toRoute(['weekly']) ?>">
                        <i class="fa fa-calendar-minus-o mr-1"></i> Weekly Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark font-weight-bold" href="<?= Url::toRoute(['monthly']) ?>">
                        <i class="fa fa-calendar mr-1"></i> Monthly Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" href="<?= Url::toRoute(['yearly']) ?>">
                        <i class="fa fa-calendar-o mr-1"></i> Yearly Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark font-weight-bold" href="<?= Url::toRoute(['balance-sheet']) ?>">
                        <i class="fa fa-line-chart mr-1"></i> Balance Sheet
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <a href="<?= Url::toRoute(['export', 'type' => 'yearly', 'date' => $selectedYear . '-01-01']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-xs">
                    <i class="fa fa-file-excel-o mr-1"></i> Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <?php
            $form = TActiveForm::begin([
                'id' => 'summary-form',
                'action' => Url::toRoute(['yearly']),
                'method' => "GET",
                'options' => ['class' => 'form-inline d-flex flex-wrap align-items-center gap-2']
            ]);
            ?>
            <label class="font-weight-bold text-dark mr-2 mb-0">Select Year:</label>
            <div class="input-group input-group-sm mr-2">
                <?php
                echo DatePicker::widget([
                    'name' => 'year',
                    'value' => $selectedYear . '-01-01',
                    'dateFormat' => 'yyyy',
                    'options' => [
                        'class' => 'form-control form-control-sm',
                        'autoclose' => true,
                    ],
                    'clientOptions' => [
                        'maxDate' => 'yyyy',
                        'changeYear' => true,
                        'changeMonth' => false
                    ]
                ]);
                ?>
            </div>
            <?= Html::submitButton('<i class="fa fa-search mr-1"></i> Filter', ['id' => 'summary-form-submit', 'class' => 'btn btn-sm btn-primary rounded-pill px-3']) ?>

            <div class="ml-auto text-muted font-weight-bold small">
                <i class="fa fa-calendar mr-1"></i> Year Span: <span class="badge badge-light-primary text-dark"><?= Html::encode($selectedYear . '-01-01') ?> &rarr; <?= Html::encode($selectedYear . '-12-31') ?></span>
            </div>
            <?php TActiveForm::end(); ?>
        </div>
    </div>

    <!-- Summary Data Grid Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <h5 class="card-title font-weight-bold text-dark mb-3">
                <i class="fa fa-table text-primary mr-2"></i> Yearly Executive Summary Breakdown
            </h5>
            <?php
            echo TGridView::widget([
                'id' => 'export-grid-view',
                'enableRowClick' => false,
                'summary' => false,
                'dataProvider' => new ArrayDataProvider([
                    'allModels' => $items,
                    'pagination' => [
                        'pageSize' => 20
                    ]
                ])
            ]);
            ?>
        </div>
    </div>
</div>
