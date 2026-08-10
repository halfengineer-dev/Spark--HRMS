<?php
/**
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */

use miloschuman\highcharts\Highcharts;
use app\modules\pms\models\Task;
use app\modules\pms\models\Project;
use app\modules\helpdesk\models\Ticket;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\pms\models\Timer;
use app\models\EmailQueue;
use app\modules\logger\models\Log;
use app\models\User;

$taskCount = class_exists(Task::class) ? (int) Task::getMy()->count() : 0;
$projectCount = class_exists(Project::class) ? (int) Project::getMy()->count() : 0;
$ticketCount = class_exists(Ticket::class) ? (int) Ticket::getMy()->count() : 0;
$leaveCount = class_exists(LeaveRequest::class) ? (int) LeaveRequest::getMy()->count() : 0;

$presentUsers = class_exists(Record::class) && method_exists(Record::class, 'getPresent') ? (int) Record::getPresent()->count() : 0;
$workingUsers = class_exists(Timer::class) ? (int) Timer::find()->where(['state_id' => Timer::STATE_START])->count() : 0;
$pendingEmails = class_exists(EmailQueue::class) && method_exists(EmailQueue::class, 'findActive') ? (int) EmailQueue::findActive(0)->count() : 0;
$totalLogs = class_exists(Log::class) ? (int) Log::find()->count() : 0;
?>

<div class="row dashboard-charts mt-4">
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100 chart-card">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fa fa-pie-chart text-primary mr-2"></i> Workload & Task Overview
                </h5>
                <span class="badge badge-light-primary px-3 py-2 rounded-pill">My Metrics</span>
            </div>
            <div class="card-body">
                <?php
                echo Highcharts::widget([
                    'options' => [
                        'credits' => ['enabled' => false],
                        'chart' => [
                            'type' => 'pie',
                            'height' => 280,
                            'backgroundColor' => 'transparent',
                        ],
                        'title' => ['text' => ''],
                        'plotOptions' => [
                            'pie' => [
                                'innerSize' => '60%',
                                'borderWidth' => 0,
                                'allowPointSelect' => true,
                                'cursor' => 'pointer',
                                'dataLabels' => [
                                    'enabled' => true,
                                    'format' => '<b>{point.name}</b>: {point.y}',
                                    'style' => [
                                        'fontFamily' => 'inherit',
                                        'fontSize' => '12px'
                                    ]
                                ]
                            ]
                        ],
                        'series' => [[
                            'name' => 'Count',
                            'data' => [
                                ['name' => 'Pending Tasks', 'y' => $taskCount, 'color' => '#4e73df'],
                                ['name' => 'Active Projects', 'y' => $projectCount, 'color' => '#1cc88a'],
                                ['name' => 'Helpdesk Tickets', 'y' => $ticketCount, 'color' => '#f6c23e'],
                                ['name' => 'Leave Requests', 'y' => $leaveCount, 'color' => '#e74a3b'],
                            ]
                        ]]
                    ]
                ]);
                ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100 chart-card">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fa fa-bar-chart text-success mr-2"></i> Activity & System Snapshot
                </h5>
                <span class="badge badge-light-success px-3 py-2 rounded-pill">Real-time</span>
            </div>
            <div class="card-body">
                <?php
                echo Highcharts::widget([
                    'options' => [
                        'credits' => ['enabled' => false],
                        'chart' => [
                            'type' => 'column',
                            'height' => 280,
                            'backgroundColor' => 'transparent',
                        ],
                        'title' => ['text' => ''],
                        'xAxis' => [
                            'categories' => ['Present Users', 'Working Timers', 'Pending Emails', 'Logs Count'],
                            'labels' => ['style' => ['fontSize' => '12px']]
                        ],
                        'yAxis' => [
                            'title' => ['text' => 'Count'],
                            'min' => 0
                        ],
                        'legend' => ['enabled' => false],
                        'plotOptions' => [
                            'column' => [
                                'borderRadius' => 6,
                                'colorByPoint' => true,
                                'colors' => ['#1cc88a', '#36b9cc', '#f6c23e', '#858796']
                            ]
                        ],
                        'series' => [[
                            'name' => 'Volume',
                            'data' => [$presentUsers, $workingUsers, $pendingEmails, $totalLogs]
                        ]]
                    ]
                ]);
                ?>
            </div>
        </div>
    </div>
</div>
