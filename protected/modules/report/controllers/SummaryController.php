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
use app\modules\inventory\models\Item;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use Yii;
use app\modules\pms\models\Milestone;
use app\modules\finance\models\Projection;
use yii\data\ArrayDataProvider;

/**
 * UserController implements the CRUD actions for User model.
 */
class SummaryController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'weekly',
                            'monthly',
                            'yearly',
                            'daily',
                            'balance-sheet'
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

    public function actionIndex()
    {
        $date = date('Y-m-d');

        $request = Yii::$app->request->get('date');

        if (isset($request)) {
            $date = $request;
        }

        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];

        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($date,null) . ' [ New ]';
                    $columns['second'] = Project::getProjectSummary($date,Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getProjectSummary($date,Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getUserReport($date) . ' [ New ]';
                    $columns['second'] = User::getRemovedUserSummary($date) . ' [ Deleted ]';
                    $columns['third'] = User::getUserReport($date,10) . ' [ Trainee ]';
                    break;

                case 'Status':
                    $columns['first'] = UserStatus::getDailyWorkTime($date) . ' [ Total Working Hours ]';
                    $columns['second'] = ProjectStatus::getDailyTime($date) . ' [ Total Project Status Working Hours ]';
                    $columns['third'] = "";
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getInvoiceSummary($date) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getInvoiceSummary($date, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getInvoiceSummary($date,Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getExpensesSummary($date) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getExpensesSummary($date, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getExpensesSummary($date, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getTaskSummary($date) . ' [ New ]';
                    $columns['second'] = Task::getTaskSummary($date,  Task::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Task::getTaskSummary($date, Task::STATE_UNDERREVIEW) . ' [ UnderReview ]';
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
   
    public function actionWeekly()
    {
        $date = date('Y-m-d');
        $request = Yii::$app->request->get('date');
        
        if (isset($request) && $request != null) {
            $date = $request;
            $year = date('Y', strtotime($request));
            $week_no = date('W', strtotime($request));
            
            $week_start = date('Y-m-d', strtotime($year . 'W' . $week_no));
        } else {
            $week_start = date('Y-m-d', strtotime('monday this week'));
        }
        
        $week_end = date('Y-m-d', strtotime('+6 days' . $week_start));
        
        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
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
                    $columns['third'] = Project::getWeeklyProjects($week_start, $week_end,Project::STATE_CLOSED) . ' [ Completed ]';
                    break;
                    
                case 'User':
                    $columns['first'] =  User::getWeeklyUserSummary($week_start, $week_end). ' [ New ]';
                    $columns['second'] =  User::getWeeklyRemoved($week_start, $week_end). ' [ Deleted ]';
                    $columns['third'] =  User::getWeeklyUserSummary($week_start, $week_end,10). ' [ Trainee ]';
                    break;
                    
                case 'Status':
                    $columns['first'] = UserStatus::getWeeklyWorkTime($week_start, $week_end) . ' [ Total Working Hours ]';
                    $columns['second'] = ProjectStatus::getWeeklyTime($week_start, $week_end) . ' [ Total Project Status Working Hours ]';
                    $columns['third'] = "";
                    break;
                case 'Invoice':
                    $columns['first'] = Invoice::getWeeklyNew($week_start, $week_end) . ' [ New Invoices (USD) ]';
                    $columns['second'] = Invoice::getWeeklyNew($week_start, $week_end, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                    $columns['third'] = Invoice::getWeeklyNew($week_start, $week_end,Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                    break;
                case 'Expense':
                    $columns['first'] = Expense::getWeeklyNew($week_start, $week_end) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getWeeklyNew($week_start, $week_end, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getWeeklyNew($week_start, $week_end, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                    break;
                case 'Task':
                    $columns['first'] = Task::getWeeklyTask($week_start, $week_end) . ' [ New ]';
                    $columns['second'] = Task::getWeeklyTask($week_start, $week_end, Task::STATE_INPROGRESS) . ' [ InProgress ]';
                    $columns['third'] = Task::getWeeklyTask($week_start, $week_end,Task::STATE_UNDERREVIEW) . ' [ UnderReview ]';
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
            'date' =>  $date
            
        ]);
    }

    public function actionMonthly()
    {       
        $request = Yii::$app->request->get('date');
        
        if (isset($request) && $request != null) {
            $date =new \DateTime($request);
            $month =$date->format('Y-m');
        } else {
            $month = date('Y-m');      
        }

        $models = [
          'Project' => 'Project',
          'User' => 'User',
          'Status' => 'Work Time',
          'Invoice' => 'Invoices',
          'Expense' => 'Expenses',
          'Task' => 'Task',
          'Inventory & Assets' => 'Inventory & Assets',
          'TestRequest' => 'TestRequest'
        ];

        $dataArray =[];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($month) . ' [ New ]';
                    $columns['second'] = Project::getProjectSummary($month, Project::STATE_FAILED) . ' [ Failed ]';
                    $columns['third'] = Project::getProjectSummary($month,Project::STATE_CLOSED) . ' [ Completed ]';
                    break;

                case 'User':
                    $columns['first'] = User::getUserReport($month) . ' [ New ]';
                    $columns['second'] = User::getRemovedUserSummary($month) . ' [ Deleted ]';
                    $columns['third'] = User::getUserReport($month,10) . ' [ Trainee ]';
                    break;
                 case 'Status':
                     $columns['first'] = UserStatus::getMonthlyWorkTime($month) . ' [ Total Working Hours ]';
                     $columns['second'] = ProjectStatus::getMonthlyWorkTime($month) . ' [ Total Project Status Working Hours ]';
                    $columns['third'] = "";
                    break;
                 case 'Invoice':
                     $columns['first'] = Invoice::getInvoiceSummary($month) . ' [ New Invoices (USD) ]';
                     $columns['second'] = Invoice::getInvoiceSummary($month, Invoice::STATE_SUBMITTED) . ' [ Pending Invoices (USD) ]';
                     $columns['third'] = Invoice::getInvoiceSummary($month,Invoice::STATE_PAID) . ' [ Paid Invoices (USD) ]';
                     break;
                case 'Expense':
                    $columns['first'] = Expense::getExpensesSummary($month) . ' [ New Expenses (USD) ]';
                    $columns['second'] = Expense::getExpensesSummary($month, Expense::STATE_UNPAID) . ' [ Pending Expenses (USD) ]';
                    $columns['third'] = Expense::getExpensesSummary($month, Expense::STATE_PAID) . ' [ Paid Expenses (USD) ]';
                     break;
                 case 'Task':
                     $columns['first'] = Task::getTaskSummary($month) . ' [ New ]';
                     $columns['second'] = Task::getTaskSummary($month, Task::STATE_INPROGRESS) . ' [ InProgress ]';
                     $columns['third'] = Task::getTaskSummary($month,Task::STATE_UNDERREVIEW) . ' [ UnderReview ]';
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

    public function actionYearly()
    {
        $request = Yii::$app->request->get('date');
     
        if (isset($request) && $request != null) {
            $date = new \DateTime($request.'-01-01');
            $year =$date->format('Y');
         
        } else {
            $year = date('Y');
            $date = date('Y-m-d');
        }
        $models = [
            'Project' => 'Project',
            'User' => 'User',
            'Status' => 'Work Time',
            'Invoice' => 'Invoices',
            'Expense' => 'Expenses',
            'Task' => 'Task',
            'Inventory & Assets' => 'Inventory & Assets',
            'TestRequest' => 'TestRequest'
        ];
        
        $dataArray = array();
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'Project':
                    $columns['first'] = Project::getProjectSummary($year) . '[ New ]';
                    $columns['second'] = Project::getProjectSummary($year, Project::STATE_FAILED) . '[ Failed ]';
                    $columns['third'] = Project::getProjectSummary($year,Project::STATE_CLOSED) . '[ Completed ]';
                    break;

               case 'User':
                   $columns['first'] = User::getUserReport($year) . '[ New ]';
                   $columns['second'] = User::getRemovedUserSummary($year) . '[ Deleted ]';
                   $columns['third'] = User::getUserReport($year,10) . '[ Trainee ]';
                    break;
               case 'Status':
                   $columns['first'] = UserStatus::getYearlyWorkTime($year) . '[ Total Working Hours ]';
                   $columns['second'] = ProjectStatus::getYearlyWorkTime($year) . '[ Total Project Status Working Hours ]';
                    $columns['third'] = ""; 
                    break;
               case 'Invoice':
                   $columns['first'] = Invoice::getInvoiceSummary($year) . '[ New Invoices (USD) ]';
                   $columns['second'] = Invoice::getInvoiceSummary($year, Invoice::STATE_SUBMITTED) . '[ Pending Invoices (USD) ]';
                   $columns['third'] = Invoice::getInvoiceSummary($year,Invoice::STATE_PAID) . '[ Paid Invoices (USD) ]';
                   break;
             case 'Expense':
                 $columns['first'] = Expense::getExpensesSummary($year) . '[ New Expenses (USD) ]';
                 $columns['second'] = Expense::getExpensesSummary($year, Expense::STATE_UNPAID) . '[ Pending Expenses (USD) ]';
                 $columns['third'] = Expense::getExpensesSummary($year, Expense::STATE_PAID) . '[ Paid Expenses (USD) ]';
                   break;
               case 'Task':
                   $columns['first'] = Task::getTaskSummary($year) . '[ New ]';
                   $columns['second'] = Task::getTaskSummary($year, Task::STATE_INPROGRESS) . '[ InProgress ]';
                   $columns['third'] = Task::getTaskSummary($year,Task::STATE_UNDERREVIEW) . '[ UnderReview ]';
                   break;
                  case 'Inventory & Assets':
                      $columns['first'] = Item::getInventorySummary($year) . '[ New Inventory ]';
                   $columns['second'] = Device::getReportAsset($year) . '[ New Assets ]';
                   $columns['third'] = Device::getReportAsset($year, Device::STATE_DISCARD) . '[ Discarded Assets ]';
                   break;
               case 'TestRequest':
                   $columns['first'] = Request::getTestRequestSummary($year) . '[ New ]';
                   $columns['second'] = Request::getTestRequestSummary($year, Request::STATE_INPROGRESS) . '[ InProgress ]';
                   $columns['third'] = Request::getTestRequestSummary($year, Request::STATE_COMPLETED) . '[ Completed ]';
                   break;

            }
            $dataArray[] = $columns;
        }
        return $this->render('yearly-summary', [
            'items' => $dataArray,
            'year' => $year,
            'date' =>$date
        ]);
    }
    
    public function actionBalanceSheet($company_id=null)
    {
 
        $total_array = [];
        $total_expense = 0;
        $total_gross = 0;
        $total_income = 0;
        $total_project_amount = 0;
        $asc_months = Project::getLast12Months();
        $dataArray = [];
        $columns = [];
        $new_project=[];
        $gross_income =[];
        $income =[];
        $expense = [];
        $projected_projects =[];
        $projected_income =[];
        $projected_expenses = [];
        
        $get= \Yii::$app->request->get();
        if($get){
            $company_id = isset($get['company_id'])?$get['company_id']:null;
        }
        
        foreach ($asc_months as $key) {        
            $columns['time'] = $key;
            $columns['expense'] = Expense::getExpensesSummary($key,null,$company_id);
            $columns['gross_income'] = Invoice::getInvoiceSummary($key,Invoice::STATE_PAID,$company_id);
            $columns['income'] = $columns['gross_income'] * 0.9;
            $columns['new_project'] = Milestone::getNewMilestones($key,$company_id);       
            $columns['projected_projects'] = Projection::getProjectionAmount($key, "project");
            $columns['projected_income'] = Projection::getProjectionAmount($key, "income");
            $columns['projected_expenses'] = Projection::getProjectionAmount($key, "expense");   
            
            $dataArray[] = $columns;
            
            $new_project[$key]= $columns['new_project'];
            $gross_income[$key] = $columns['gross_income'];
            $income[$key] = $columns['income'];
            $expense[$key] = $columns['expense'];
            $projected_projects[$key] = $columns['projected_projects'];
            $projected_income[$key] = $columns['projected_income'];
            $projected_expenses[$key] = $columns['projected_expenses'];
            
            $total_expense += $columns['expense'];
            $total_gross += $columns['gross_income'];
            $total_income += $columns['income'];
            $total_project_amount += $columns['new_project'];
        }
        $dataProvider =   new ArrayDataProvider([
            'allModels' => $dataArray
        ]);
        $total_array['expense'] = $total_expense;
        $total_array['gross'] = $total_gross;
        $total_array['income'] = $total_income;
        $total_array['project'] = $total_project_amount;
 
        return $this->render('balance-sheet', [
            'items' => $dataProvider,
            'new_project' => $new_project,
            'gross_income' => $gross_income,
            'income' =>$income,
            'expense' => $expense,
            'projected_projects' =>$projected_projects,
            'projected_income' =>$projected_income,
            'projected_expenses' => $projected_expenses,          
           'total' => $total_array,
            'company_id' => $company_id
        ]);
    }
}
