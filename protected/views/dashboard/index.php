<?php
/**
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TDashboard;
use app\models\User;
use app\modules\review\widgets\ReviewPackage;
use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];

$user = Yii::$app->user->identity;
$hour = (int) date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}
?>

<div class="wrapper dashboard-v2">
    <?= ReviewPackage::widget() ?>

    <!-- Hero Banner & Welcome Card -->
    <div class="card border-0 shadow-sm mb-4 dashboard-hero-card">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-7 col-12 mb-3 mb-md-0">
                    <div class="d-flex align-items-center">
                        <div class="hero-avatar mr-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fa fa-user-circle-o fa-2x"></i>
                        </div>
                        <div>
                            <span class="text-muted font-weight-bold text-uppercase small letter-spacing-1"><?= $greeting ?></span>
                            <h3 class="font-weight-bold text-dark mb-1">
                                <?= Html::encode($user ? $user->full_name : 'User') ?>
                            </h3>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="badge badge-primary px-3 py-1 font-weight-normal mr-2">
                                    <i class="fa fa-shield mr-1"></i> <?= Html::encode($user ? $user->getRole() : 'Member') ?>
                                </span>
                                <span class="text-muted small">
                                    <i class="fa fa-calendar mr-1"></i> <?= date('l, F j, Y') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 col-12 text-md-right">
                    <div class="quick-actions-title mb-2 text-muted font-weight-bold small text-uppercase">Quick Actions</div>
                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                        <a href="<?= Url::toRoute('/pms/task/add') ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-xs">
                            <i class="fa fa-plus mr-1"></i> Create Task
                        </a>
                        <a href="<?= Url::toRoute('/pms/project-status/add') ?>" class="btn btn-sm btn-info rounded-pill px-3 shadow-xs">
                            <i class="fa fa-check-square-o mr-1"></i> Submit Status
                        </a>
                        <a href="<?= Url::toRoute('/attendance/leave-request/add') ?>" class="btn btn-sm btn-warning text-white rounded-pill px-3 shadow-xs">
                            <i class="fa fa-calendar-plus-o mr-1"></i> Apply Leave
                        </a>
                        <a href="<?= Url::toRoute('/pms/timer/my') ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-xs">
                            <i class="fa fa-clock-o mr-1"></i> My Timers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Overview Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <h5 class="font-weight-bold text-dark mb-0">
                    <i class="fa fa-tachometer text-primary mr-2"></i> Key Metrics & Status
                </h5>
            </div>

            <?php
            if (User::isAdmin()) {
                echo $this->render('_admin');
            }
            ?>

            <?= $this->render('_my') ?>
            <?= $this->render('_managed') ?>
        </div>
    </div>

    <!-- Interactive Charts Section -->
    <?= $this->render('_charts') ?>

    <div class="clearfix"></div>

    <!-- Additional Dashboard Widgets -->
    <div class="mt-4">
        <?= TDashboard::widget([
            'items' => $items
        ]); ?>
    </div>
</div>
