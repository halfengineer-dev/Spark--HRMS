<?php
/**
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => ['index']
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Balance Sheet Report');

$totalGross = is_array($gross_income) ? array_sum($gross_income) : 0;
$totalNet = is_array($income) ? array_sum($income) : 0;
$totalExpense = is_array($expense) ? array_sum($expense) : 0;
$totalProjects = is_array($new_project) ? array_sum($new_project) : 0;
$netMargin = $totalNet - $totalExpense;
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
                    <a class="nav-link text-dark font-weight-bold" href="<?= Url::toRoute(['yearly']) ?>">
                        <i class="fa fa-calendar-o mr-1"></i> Yearly Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" href="<?= Url::toRoute(['balance-sheet']) ?>">
                        <i class="fa fa-line-chart mr-1"></i> Balance Sheet
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <a href="<?= Url::toRoute(['export', 'type' => 'balance-sheet', 'years' => $years, 'months' => $months]) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-xs">
                    <i class="fa fa-file-excel-o mr-1"></i> Export Balance Sheet CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Executive Financial Metric Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white rounded-lg p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase small font-weight-bold opacity-80">Gross Invoiced</span>
                    <i class="fa fa-usd fa-lg"></i>
                </div>
                <h3 class="font-weight-bold mb-0">$<?= number_format($totalGross, 2) ?></h3>
                <small class="opacity-75">12-Month Total Gross</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
            <div class="card border-0 shadow-sm bg-gradient-success text-white rounded-lg p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase small font-weight-bold opacity-80">Net Revenue</span>
                    <i class="fa fa-money fa-lg"></i>
                </div>
                <h3 class="font-weight-bold mb-0">$<?= number_format($totalNet, 2) ?></h3>
                <small class="opacity-75">Net Collected Income</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
            <div class="card border-0 shadow-sm bg-gradient-danger text-white rounded-lg p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase small font-weight-bold opacity-80">Total Expenses</span>
                    <i class="fa fa-credit-card fa-lg"></i>
                </div>
                <h3 class="font-weight-bold mb-0">$<?= number_format($totalExpense, 2) ?></h3>
                <small class="opacity-75">Operational Expenditures</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm bg-gradient-info text-white rounded-lg p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase small font-weight-bold opacity-80">Net Margin</span>
                    <i class="fa fa-calculator fa-lg"></i>
                </div>
                <h3 class="font-weight-bold mb-0">$<?= number_format($netMargin, 2) ?></h3>
                <small class="opacity-75">Net Surplus / Profit</small>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <?php
            $form = TActiveForm::begin([
                'method' => "GET",
                'action' => Url::toRoute(['/report/summary/balance-sheet']),
                'options' => ['class' => 'form-inline d-flex flex-wrap align-items-center gap-2']
            ]);
            ?>
            <label class="font-weight-bold text-dark mr-2 mb-0">Adjust Timeline:</label>
            
            <div class="input-group input-group-sm mr-2">
                <div class="input-group-prepend"><span class="input-group-text">Minus Years</span></div>
                <?= Html::dropDownList('years', Html::encode($years), [0, 1, 2, 3, 4, 5], [
                    'class' => 'form-control form-control-sm',
                    'onchange' => 'this.form.submit()'
                ]); ?>
            </div>

            <div class="input-group input-group-sm mr-2">
                <div class="input-group-prepend"><span class="input-group-text">Minus Months</span></div>
                <?= Html::dropDownList('months', Html::encode($months), [0, 1, 2, 3, 4, 5], [
                    'class' => 'form-control form-control-sm',
                    'onchange' => 'this.form.submit()'
                ]); ?>
            </div>

            <div class="ml-auto text-muted font-weight-bold small">
                <i class="fa fa-cubes mr-1"></i> Total Projects Count: <span class="badge badge-light-primary text-dark"><?= $totalProjects ?></span>
            </div>
            <?php TActiveForm::end(); ?>
        </div>
    </div>

    <!-- Highcharts Chart Section -->
    <?= $this->render('_chart', [
        'months' => $asc_months,
        'new_project' => $new_project,
        'gross_income' => $gross_income,
        'income' => $income,
        'expense' => $expense,
        'projected_projects' => $projected_projects,
        'projected_income' => $projected_income,
        'projected_expenses' => $projected_expenses
    ]); ?>

    <!-- Grid Data Table Section -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-3">
            <h5 class="card-title font-weight-bold text-dark mb-3">
                <i class="fa fa-table text-primary mr-2"></i> Balance Sheet Data Breakdown
            </h5>
            <?= $this->render('_grid', ['items' => $items]); ?>
        </div>
    </div>
</div>
