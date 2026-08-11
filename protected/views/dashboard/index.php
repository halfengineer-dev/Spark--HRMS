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
                <!-- Left: Greeting & Date -->
                <div class="col-lg-5 col-md-12 mb-3 mb-lg-0">
                    <h3 class="greeting-title mb-2">
                        <span id="dynamic-greeting"><?= $greeting ?></span>, <span class="user-highlight"><?= Html::encode($user ? $user->full_name : 'User') ?></span> 👋
                    </h3>
                    <div class="date-badge">
                        <i class="fa fa-calendar"></i> <?= date('l, F jS Y') ?>
                    </div>
                </div>

                <!-- Right: Quick Actions (Parallel) -->
                <div class="col-lg-7 col-md-12 text-lg-right">
                    <div class="d-flex align-items-center justify-content-lg-end flex-wrap gap-2">
                        <span class="text-white-70 small font-weight-bold text-uppercase mr-2 letter-spacing-1">Quick Actions:</span>
                        <a href="<?= Url::toRoute('/pms/project/my') ?>" class="btn btn-quick-action btn-task">
                            <i class="fa fa-plus-circle mr-1"></i> Create Task
                        </a>
                        <a href="<?= Url::toRoute('/user-status/add') ?>" class="btn btn-quick-action btn-status">
                            <i class="fa fa-check-circle mr-1"></i> Submit Status
                        </a>
                        <a href="<?= Url::toRoute('/attendance/leave-request/add') ?>" class="btn btn-quick-action btn-leave">
                            <i class="fa fa-calendar-plus mr-1"></i> Apply Leave
                        </a>
                        <a href="<?= Url::toRoute('/pms/timer/my') ?>" class="btn btn-quick-action btn-timer">
                            <i class="fa fa-clock mr-1"></i> My Timers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var greetingEl = document.getElementById("dynamic-greeting");
            if (greetingEl) {
                var hour = new Date().getHours();
                var greetingText = "Good Evening";
                if (hour < 12) {
                    greetingText = "Good Morning";
                } else if (hour < 18) {
                    greetingText = "Good Afternoon";
                }
                greetingEl.textContent = greetingText;
            }
        });
    </script>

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