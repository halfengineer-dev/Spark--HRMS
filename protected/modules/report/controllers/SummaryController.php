<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\report\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\UserStatus;
use app\modules\asset\models\Device;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Projection;
use app\modules\helpdesk\models\Ticket;
use app\modules\inventory\models\Item;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use yii\data\ArrayDataProvider;
use yii\helpers\VarDumper;

/**
 * UserController implements the CRUD actions for User model.
 */
class SummaryController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'weekly',
                            'monthly',
                            'yearly',
                            'daily',
                            'balance-sheet',
                            'export'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function actionIndex($date = null)
    {
        if (! isset($date)) {
            $date = date('Y-m-d');
        }

        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Tickets' => 'Tickets',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];

        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($date, null) . ' [ New ]';
                    $columns['second'] = Project::getProjectSummary($date, Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getProjectSummary($date, Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getUserReport($date) . ' [ New ]';
                    $columns['second'] = User::getRemovedUserSummary($date) . ' [ Deleted ]';
                    $columns['third'] = User::getUserReport($date, 10) . ' [ Trainee ]';
                    break;

                case 'Status':
                    $columns['first'] = UserStatus::getDailyWorkTime($date) . ' [ User Status Hours ]';
                    $columns['second'] = ProjectStatus::getDailyTime($date) . ' [ Technical Working Hours ]';
                    $columns['third'] = ProjectStatus::getDailyTime($date, null, 1) . ' [ Non-Technical Working Hours ]';
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getInvoiceSummary($date) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getInvoiceSummary($date, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getInvoiceSummary($date, Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getExpensesSummary($date) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getExpensesSummary($date, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getExpensesSummary($date, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getTaskSummary($date) . ' [ New ]';
                    $columns['second'] = Task::getTaskSummary($date, Task::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Task::getTaskSummary($date, Task::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;
                case 'Tickets':
                    $columns['first'] = Ticket::getTicketSummary($date) . ' [ New ]';
                    $columns['second'] = Ticket::getTicketSummary($date, Ticket::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Ticket::getTicketSummary($date, Ticket::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;
                case 'Inventory & Assets':
                    $columns['first'] = Item::getInventorySummary($date) . ' [ New Inventory ]';
                    $columns['second'] = Device::getReportAsset($date) . ' [ New Assets ]';
                    $columns['third'] = Device::getReportAsset($date, Device::STATE_DISCARD) . ' [ Discarded Assets ]';
                    break;
                case 'TestRequest':
                    $columns['first'] = Request::getTestRequestSummary($date, null) . ' [ New ]';
                    $columns['second'] = Request::getTestRequestSummary($date, Request::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Request::getTestRequestSummary($date, Request::STATE_COMPLETED) . ' [ Completed ]';
                    break;
            }
            $dataArray[] = $columns;
        }
        return $this->render('index', [
            'items' => $dataArray,
            'date' => $date
        ]);
    }

    public function actionWeekly($date = null)
    {
        if (! isset($date)) {
            $date = date('Y-m-d');
        }

        $week_end = $date;

        $week_start = date('Y-m-d', strtotime($date . ' -7 days'));

        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Tickets' => 'Tickets',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];

        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getWeeklyProjects($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = Project::getWeeklyProjects($week_start, $week_end, Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getWeeklyProjects($week_start, $week_end, Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getWeeklyUserSummary($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = User::getWeeklyRemoved($week_start, $week_end) . ' [ Deleted ]';
                    $columns['third'] = User::getWeeklyUserSummary($week_start, $week_end, 10) . ' [ Trainee ]';
                    break;

                case 'Status':
                    $columns['first'] = UserStatus::getWeeklyWorkTime($week_start, $week_end) . ' [ User Status Hours ]';
                    $columns['second'] = ProjectStatus::getWeeklyTime($week_start, $week_end, null, 1) . ' [ Technical Working Hours ]';
                    $columns['third'] = ProjectStatus::getWeeklyTime($week_start, $week_end, null, 1) . ' [ Non-Technical Working Hours ]';
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getWeeklyNew($week_start, $week_end) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getWeeklyNew($week_start, $week_end, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getWeeklyNew($week_start, $week_end, Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getWeeklyNew($week_start, $week_end) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getWeeklyNew($week_start, $week_end, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getWeeklyNew($week_start, $week_end, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getWeeklyTask($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = Task::getWeeklyTask($week_start, $week_end, Task::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Task::getWeeklyTask($week_start, $week_end, Task::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;

                case 'Tickets':
                    $columns['first'] = Ticket::getWeeklyTicket($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = Ticket::getWeeklyTicket($week_start, $week_end, Ticket::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Ticket::getWeeklyTicket($week_start, $week_end, Ticket::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;

                case 'Inventory & Assets':
                    $columns['first'] = Item::getWeeklyInventory($week_start, $week_end) . ' [ New Inventory ]';
                    $columns['second'] = Device::getWeeklyAsset($week_start, $week_end) . ' [ New Assets ]';
                    $columns['third'] = Device::getWeeklyAsset($week_start, $week_end, Device::STATE_DISCARD) . ' [ Discarded Assets ]';
                    break;
                case 'TestRequest':
                    $columns['first'] = Request::getWeeklyTestRequest($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = Request::getWeeklyTestRequest($week_start, $week_end, Request::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Request::getWeeklyTestRequest($week_start, $week_end, Request::STATE_COMPLETED) . ' [ Completed ]';
                    break;
            }
            $dataArray[] = $columns;
        }

        return $this->render('weekly-summary', [
            'items' => $dataArray,
            'week_start' => $week_start,
            'week_end' => $week_end,
            'date' => $date
        ]);
    }

    public function actionMonthly($month = null)
    {
        if (! isset($month)) {
            $month = date('Y-m');
        }

        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Tickets' => 'Tickets',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];

        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($month) . ' [ New ]';
                    $columns['second'] = Project::getProjectSummary($month, Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getProjectSummary($month, Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getUserReport($month) . ' [ New ]';
                    $columns['second'] = User::getRemovedUserSummary($month) . ' [ Deleted ]';
                    $columns['third'] = User::getUserReport($month, 10) . ' [ Trainee ]';
                    break;
                case 'Status':
                    $columns['first'] = UserStatus::getMonthlyWorkTime($month) . ' [ User Status Hours ]';
                    $columns['second'] = ProjectStatus::getMonthlyWorkTime($month, null, 0) . ' [ Technical Working Hours ]';
                    $columns['third'] = ProjectStatus::getMonthlyWorkTime($month, null, 1) . ' [ Non-Technical Working Hours ]';
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getInvoiceSummary($month) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getInvoiceSummary($month, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getInvoiceSummary($month, Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getExpensesSummary($month) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getExpensesSummary($month, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getExpensesSummary($month, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getTaskSummary($month) . ' [ New ]';
                    $columns['second'] = Task::getTaskSummary($month, Task::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Task::getTaskSummary($month, Task::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;

                case 'Tickets':
                    $columns['first'] = Ticket::getTicketSummary($month) . ' [ New ]';
                    $columns['second'] = Ticket::getTicketSummary($month, Ticket::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Ticket::getTicketSummary($month, Ticket::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;

                case 'Inventory & Assets':
                    $columns['first'] = Item::getInventorySummary($month) . ' [ New Inventory ]';
                    $columns['second'] = Device::getReportAsset($month) . ' [ New Assets ]';
                    $columns['third'] = Device::getReportAsset($month, Device::STATE_DISCARD) . ' [ Discarded Assets ]';
                    break;
                case 'TestRequest':
                    $columns['first'] = Request::getTestRequestSummary($month) . ' [ New ]';
                    $columns['second'] = Request::getTestRequestSummary($month, Request::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Request::getTestRequestSummary($month, Request::STATE_COMPLETED) . ' [ Completed ]';
                    break;
            }
            $dataArray[] = $columns;
        }

        return $this->render('monthly-summary', [
            'items' => $dataArray,
            'month' => $month
        ]);
    }

    public function actionYearly($year = null)
    {
        if ($year == null) {
            $year = date('Y');
        }
        $models = [
            'Project' => 'Project',
            'User' => 'User',
            // 'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Tickets' => 'Tickets',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];

        $dataArray = array();
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($year) . ' [ New ]';
                    $columns['second'] = Project::getProjectSummary($year, Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getProjectSummary($year, Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getUserReport($year) . ' [ New ]';
                    $columns['second'] = User::getRemovedUserSummary($year) . ' [ Deleted ]';
                    $columns['third'] = User::getUserReport($year, 10) . ' [ Trainee ]';
                    break;
                case 'Status':
                    $columns['first'] = UserStatus::getYearlyWorkTime($year) . ' [ User Status Hours ]';
                    $columns['second'] = ProjectStatus::getYearlyWorkTime($year, null, 0) . ' [ Technical Working Hours ]';
                    $columns['third'] = ProjectStatus::getYearlyWorkTime($year, null, 1) . ' [ Non-Technical Working Hours ]';
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getInvoiceSummary($year) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getInvoiceSummary($year, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getInvoiceSummary($year, Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getExpensesSummary($year) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getExpensesSummary($year, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getExpensesSummary($year, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getTaskSummary($year) . ' [ New ]';
                    $columns['second'] = Task::getTaskSummary($year, Task::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Task::getTaskSummary($year, Task::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;
                case 'Tickets':
                    $columns['first'] = Ticket::getTicketSummary($year) . ' [ New ]';
                    $columns['second'] = Ticket::getTicketSummary($year, Ticket::STATE_INPROGRESS) . ' [ Pending ]';
                    $columns['third'] = Ticket::getTicketSummary($year, Ticket::STATE_UNDERREVIEW) . ' [ Completed ]';
                    break;
                case 'Inventory & Assets':
                    $columns['first'] = Item::getInventorySummary($year) . ' [ New Inventory ]';
                    $columns['second'] = Device::getReportAsset($year) . ' [ New Assets ]';
                    $columns['third'] = Device::getReportAsset($year, Device::STATE_DISCARD) . ' [ Discarded Assets ]';
                    break;
                case 'TestRequest':
                    $columns['first'] = Request::getTestRequestSummary($year) . ' [ New ]';
                    $columns['second'] = Request::getTestRequestSummary($year, Request::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Request::getTestRequestSummary($year, Request::STATE_COMPLETED) . ' [ Completed ]';
                    break;
            }
            $dataArray[] = $columns;
        }
        return $this->render('yearly-summary', [
            'items' => $dataArray,
            'year' => $year
        ]);
    }

    public static function getLast12Months($years = 0, $months = 0)
    {
        $date = new \DateTime(date('Y-m'));

        $years += 1;
        $date->modify('-' . $years . 'years');
        if ($months) {
            $date->modify('-' . $months . 'months');
        }
        $months = [];
        for ($i = 0; $i < 12; $i ++) {
            $date->modify('+1 months');
            $months[] = $date->format('Y-m');
        }

        return $months;
    }

    public function actionBalanceSheet($company_id = null, $years = '0', $months = '0')
    {
        $asc_months = self::getLast12Months($years, $months);
        $dataArray = [];
        $columns = [];
        $new_project = [];
        $gross_income = [];
        $income = [];
        $expense = [];
        $projected_projects = [];
        $projected_income = [];
        $projected_expenses = [];

        foreach ($asc_months as $key) {
            $columns['time'] = $key;
            $columns['expense'] = Expense::getExpensesSummary($key, null, $company_id);
            $columns['gross_income'] = Invoice::getInvoiceSummary($key, Invoice::STATE_PAID, $company_id);
            $columns['income'] = round($columns['gross_income'] * 0.95);
            $columns['new_project'] = Milestone::getNewMilestones($key, $company_id, 0);
            $columns['extended_project'] = Milestone::getNewMilestones($key, $company_id, 1);
            $columns['projected_projects'] = Projection::getProjectionAmount($key, "project");
            $columns['projected_income'] = Projection::getProjectionAmount($key, "income");
            $columns['projected_expenses'] = Projection::getProjectionAmount($key, "expense");

            $dataArray[$key] = $columns;

            $new_project[$key] = $columns['new_project'] + $columns['extended_project'];
            $gross_income[$key] = $columns['gross_income'];
            $income[$key] = $columns['income'];
            $expense[$key] = $columns['expense'];
            $projected_projects[$key] = $columns['projected_projects'];
            $projected_income[$key] = $columns['projected_income'];
            $projected_expenses[$key] = $columns['projected_expenses'];
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataArray
        ]);

        return $this->render('balance-sheet', [
            'items' => $dataProvider,
            'new_project' => $new_project,
            'gross_income' => $gross_income,
            'income' => $income,
            'expense' => $expense,
            'projected_projects' => $projected_projects,
            'projected_income' => $projected_income,
            'projected_expenses' => $projected_expenses,
            'company_id' => $company_id,
            'years' => $years,
            'asc_months' => $asc_months,
            'months' => $months
        ]);
    }

    public function actionExport($type = 'daily', $date = null, $years = '0', $months = '0')
    {
        if (! isset($date)) {
            $date = date('Y-m-d');
        }

        $filename = "report-" . $type . "-" . date('Y-m-d') . ".csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');

        if ($type === 'balance-sheet') {
            fputcsv($output, ['Month', 'New/Extended Projects', 'Gross Income ($)', 'Net Income ($)', 'Expenses ($)', 'Projected Projects', 'Projected Income ($)', 'Projected Expenses ($)']);
            $asc_months = self::getLast12Months($years, $months);
            foreach ($asc_months as $key) {
                $expense = Expense::getExpensesSummary($key, null, null);
                $gross = Invoice::getInvoiceSummary($key, Invoice::STATE_PAID, null);
                $income = round($gross * 0.95);
                $newProj = Milestone::getNewMilestones($key, null, 0) + Milestone::getNewMilestones($key, null, 1);
                $projProj = Projection::getProjectionAmount($key, "project");
                $projInc = Projection::getProjectionAmount($key, "income");
                $projExp = Projection::getProjectionAmount($key, "expense");

                fputcsv($output, [$key, $newProj, $gross, $income, $expense, $projProj, $projInc, $projExp]);
            }
        } else {
            fputcsv($output, ['Category', 'Primary Metric / New', 'Secondary Metric / Pending', 'Tertiary Metric / Completed']);

            $models = [
                'Project' => 'Project',
                'User' => 'User',
                'Status' => 'Work Time',
                'Invoice' => 'Invoices',
                'Expense' => 'Expenses',
                'Task' => 'Task',
                'Tickets' => 'Tickets',
                'Inventory & Assets' => 'Inventory & Assets',
                'TestRequest' => 'TestRequest'
            ];

            foreach ($models as $key => $value) {
                $columns = [];
                $columns['id'] = $value;

                switch ($key) {
                    case 'Project':
                        $columns['first'] = Project::getProjectSummary($date, null) . ' [ New ]';
                        $columns['second'] = Project::getProjectSummary($date, Project::STATE_FAILED) . ' [ Failed ]';
                        $columns['third'] = Project::getProjectSummary($date, Project::STATE_CLOSED) . ' [ Completed ]';
                        break;
                    case 'User':
                        $columns['first'] = User::getUserReport($date) . ' [ New ]';
                        $columns['second'] = User::getRemovedUserSummary($date) . ' [ Deleted ]';
                        $columns['third'] = User::getUserReport($date, 10) . ' [ Trainee ]';
                        break;
                    case 'Status':
                        $columns['first'] = UserStatus::getDailyWorkTime($date) . ' [ User Status Hours ]';
                        $columns['second'] = ProjectStatus::getDailyTime($date) . ' [ Technical Working Hours ]';
                        $columns['third'] = ProjectStatus::getDailyTime($date, null, 1) . ' [ Non-Technical Working Hours ]';
                        break;
                    case 'Invoice':
                        $columns['first'] = Invoice::getInvoiceSummary($date) . ' [ New Invoices (USD) ]';
                        $columns['second'] = Invoice::getInvoiceSummary($date, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                        $columns['third'] = Invoice::getInvoiceSummary($date, Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                        break;
                    case 'Expense':
                        $columns['first'] = Expense::getExpensesSummary($date) . ' [ New Expenses (USD) ]';
                        $columns['second'] = Expense::getExpensesSummary($date, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                        $columns['third'] = Expense::getExpensesSummary($date, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                        break;
                    case 'Task':
                        $columns['first'] = Task::getTaskSummary($date) . ' [ New ]';
                        $columns['second'] = Task::getTaskSummary($date, Task::STATE_INPROGRESS) . ' [ Pending ]';
                        $columns['third'] = Task::getTaskSummary($date, Task::STATE_UNDERREVIEW) . ' [ Completed ]';
                        break;
                    case 'Tickets':
                        $columns['first'] = Ticket::getTicketSummary($date) . ' [ New ]';
                        $columns['second'] = Ticket::getTicketSummary($date, Ticket::STATE_INPROGRESS) . ' [ Pending ]';
                        $columns['third'] = Ticket::getTicketSummary($date, Ticket::STATE_UNDERREVIEW) . ' [ Completed ]';
                        break;
                    case 'Inventory & Assets':
                        $columns['first'] = Item::getInventorySummary($date) . ' [ New Inventory ]';
                        $columns['second'] = Device::getReportAsset($date) . ' [ New Assets ]';
                        $columns['third'] = Device::getReportAsset($date, Device::STATE_DISCARD) . ' [ Discarded Assets ]';
                        break;
                    case 'TestRequest':
                        $columns['first'] = Request::getTestRequestSummary($date, null) . ' [ New ]';
                        $columns['second'] = Request::getTestRequestSummary($date, Request::STATE_INPROGRESS) . ' [ InProgress ]';
                        $columns['third'] = Request::getTestRequestSummary($date, Request::STATE_COMPLETED) . ' [ Completed ]';
                        break;
                }
                fputcsv($output, [$columns['id'], $columns['first'], $columns['second'], $columns['third']]);
            }
        }

        fclose($output);
        exit();
    }
}
