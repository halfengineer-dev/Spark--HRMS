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
namespace app\modules\pms\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Department;
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\pms\models\Timer;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\pms\models\search\Milestone as MilestoneSearch;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\modules\pms\models\search\Timer as TimerSearch;
use app\modules\qa\models\Request;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
use app\modules\pms\models\ReleaseSheetItem;
use yii\helpers\ArrayHelper;
use yii\helpers\VarDumper;
use app\modules\pms\models\ProjectPlatform;

class ReportController extends TController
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
                            'project',
                            'task',
                            'invoice',
                            'missing-invoices',
                            'pc',
                            'effort',
                            'milestone',
                            'missing',
                            'hold',
                            'performance',
                            'work',
                            'assignment'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ],
                    [
                        'actions' => [
                            'missing-release',
                            'missing-work',
                            'timer',
                            'qa',
                            'status'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],

                    [
                        'actions' => [
                            'client',
                            'reminder',
                            'stop-all'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>10000'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            Yii::$app->getView()->registerMetaTag([
                'content' => "60",
                'name' => 'refresh'
            ]);
            return true;
        }
        return false;
    }

    /**
     * Lists all Project Summary.
     */
    public function actionIndex($company_id = null, $id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
                // Project::STATE_MAINTANCE
            ]
        ]);
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        $dataProvider->query->joinWith('projectPlatforms as pl');
        $dataProvider->query->andFilterWhere([
            'pl.type_id' => $platform_id
        ]);
        $dataProvider->query->andFilterWhere([
            'pl.state_id' => ProjectPlatform::STATE_ACTIVE
        ]);
        $dataProvider->query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

        if ($id != null) {
            $dataProvider->query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $dataProvider->query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
        ]);
    }

    public function actionHold($company_id = null, $id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [

                Project::STATE_DEV,
                Project::STATE_NSY,
                Project::STATE_PLAN,
                Project::STATE_MAINTANCE,
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        $dataProvider->query->joinWith('projectPlatforms as pl');
        $dataProvider->query->andFilterWhere([
            'pl.type_id' => $platform_id
        ]);
        $dataProvider->query->andFilterWhere([
            'pl.state_id' => ProjectPlatform::STATE_ACTIVE
        ]);
        $dataProvider->query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

        if ($id != null) {
            $dataProvider->query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $dataProvider->query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    public function actionMissing($duration = "30", $company_id = null, $id = null, $platform_id = null, $manager_id = null, $milestone_type = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $queryInvoice = Invoice::find()->alias('i');

        $startDate = date('Y-m-d', strtotime('-' . $duration . ' days'));

        $queryInvoice->where([
            '>',
            'i.paid_on',
            $startDate
        ]);

        $queryInvoice->joinWith('project as p');
        $queryInvoice->select('p.id');

        if ($company_id != null) {
            $queryInvoice->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($platform_id != null) {
            $dataProvider->query->joinWith('projectPlatforms as pl');
            $dataProvider->query->andFilterWhere([
                'pl.type_id' => $platform_id
            ]);
        }
        $dataProvider->query->andWhere([
            'not in',
            't.id',
            $queryInvoice
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination->pageSize = 100;

        if ($company_id != null) {
            $dataProvider->query->andWhere([
                't.company_id' => $company_id
            ]);
        }
        if ($id != null) {
            $dataProvider->query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $dataProvider->query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }
        return $this->render('missing', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id,
            'duration' => $duration,
            'platform_id' => $platform_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
        ]);
    }

    /**
     * Displays a Projects Report.
     */
    public function actionProject($company_id = null, $years = 0)
    {
        $searchModel = new ProjectSearch();

        $projects = Project::monthlyReport(null, 'created_on', $company_id, $years);
        $completedProjects = Project::monthlyReport(Project::STATE_CLOSED, 'actual_end_date', $company_id, $years);
        $failedProjects = Project::monthlyReport(Project::STATE_FAILED, 'actual_end_date', $company_id, $years);
        $inprogressProjects = Project::monthlyInprogress($company_id, $years);

        return $this->render('project', [
            'projects' => $projects,
            'inprogressProjects' => $inprogressProjects,
            'failedProjects' => $failedProjects,
            'completedProjects' => $completedProjects,
            'searchModel' => $searchModel,
            'company_id' => $company_id,
            'years' => $years
        ]);
    }

    public function actionWork($date = null, $id = null, $company_id = null)
    {
        if (! isset($date)) {
            $date = date('Y-m-d');
        }

        $models = [
            'New' => 'New',
            'Pending' => 'Pending',
            'Completed' => 'Completed',
            'Project Status' => 'Project Status'
        ];

        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'New':
                    $q = Task::getTaskSummaryQuery($date, null, $company_id, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('estimated_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, null, $company_id, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('estimated_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Pending':

                    $q = Task::getTaskSummaryQuery($date, Task::STATE_INPROGRESS, $company_id, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('estimated_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, Task::STATE_INPROGRESS, $company_id, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('estimated_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Completed':

                    $q = Task::getTaskSummaryQuery($date, Task::STATE_UNDERREVIEW, $company_id, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('actual_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, Task::STATE_UNDERREVIEW, $company_id, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('actual_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Project Status':
                    $q = ProjectStatus::getDailyTimeQuery($date, $company_id, 0);
                    $ct = $q->count();
                    $ht = floor($q->sum('work_time') / 3600);
                    $columns['Technical'] = $ht . ' Hours [ ' . $ct . ' ]';
                    $q = ProjectStatus::getDailyTimeQuery($date, $company_id, 1);
                    $cn = $q->count();
                    $hn = floor($q->sum('work_time') / 3600);
                    $columns['Non-Technical'] = $hn . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($hn + $ht) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
            }
            $dataArray[] = $columns;
        }
        return $this->render('work', [
            'items' => $dataArray,
            'date' => $date
        ]);
    }

    /**
     * Displays a Tasks Report.
     */
    public function actionTask($company_id = null)
    {
        $searchModel = new TaskSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $get = Yii::$app->request->get();
        if (! empty($get)) {
            $company_id = isset($get['company_id']) ? $get['company_id'] : null;
        }
        $tasks = Task::monthlyReport(null, 'created_on', $company_id);
        $completedTasks = Task::monthlyReport(Task::STATE_UNDERREVIEW, 'end_date');
        $inProgressTasks = Task::monthlyReport(Task::STATE_INPROGRESS, 'start_date');
        $assignedTasks = Task::monthlyReport(Task::STATE_ASSIGNED);

        return $this->render('task', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'tasks' => $tasks,
            'inReviewTasks' => $completedTasks,
            'inProgressTasks' => $inProgressTasks,
            'assignedTasks' => $assignedTasks,
            'company_id' => $company_id
        ]);
    }

    /**
     * Displays a Invoices Report.
     */
    public function actionInvoice($duration = "7", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-' . $duration . ' days'));
        }
        $d_start = new \DateTime(date('Y-m-d'));
        $d_end = new \DateTime($date);
        $duration = date_diff($d_end, $d_start)->format('%a');

        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" +$i day", strtotime($date)));
        }
        $asc_dates = $dates;

        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(i.paid_on)',
            $dates
        ]);
        $dataProvider->query->andFilterWhere([
            'i.company_id' => $company_id
        ]);
        $dataProvider->query->orderBy('paid_on DESC');

        $data = [];
        foreach ($asc_dates as $d) {
            $data['paid'][$d] = (int) Invoice::getDailyAmount($d, $company_id);
            $data['expected'][$d] = (int) Invoice::getDailyExpected($d, $company_id);
        }
        $model = new Invoice();

        return $this->render('invoice', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'data' => $data,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    /**
     * Displays a Invoices Report.
     */
    public function actionMissingInvoices($duration = "30", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            'i.state_id',
            [
                Invoice::STATE_DRAFT,
                Invoice::STATE_SUBMITTED
            ]
        ]);

        $dateStart = '2010-01-01';

        if ($duration != 'all') {

            $dateStart = date('Y-m-d', strtotime(" -$duration day", strtotime($date)));

            $dataProvider->query->andFilterWhere([
                'between',
                'DATE(i.created_on)',
                $dateStart,
                $date
            ]);
        }
        $dataProvider->query->andFilterWhere([
            'i.company_id' => $company_id
        ]);
        $dataProvider->query->orderBy('created_on ASC');

        return $this->render('missing-invoices', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'duration' => $duration,
            'date' => $date,
            'dateStart' => $dateStart,
            'company_id' => $company_id
        ]);
    }

    public function actionStatus($id = null, $company_id = null, $client = null)
    {
        $query = ProjectStatus::find()->alias('s')
            ->joinWith('project as p')
            ->joinWith('createdBy as c');

        $query->andFilterWhere([
            's.project_id' => $id
        ]);
        $query->select([
            's.created_by_id',
            's.project_id',
            'SUM(s.work_time) as user_work_time'
        ]);
        $query->groupBy('created_by_id');
        $query->orderBy('user_work_time DESC');
        $data = [];
        $dataTable = [];
        $total = 0;
        foreach ($query->each() as $status) {
            $hours = (int) floor($status->user_work_time / 3600);
            $total = $total + $hours;
            $data[] = [
                'name' => (string) $status->createdBy,
                'y' => $hours
            ];

            $dataTable[(string) $status->createdBy] = $hours;
        }
        return $this->render('status', [
            'id' => $id,
            'data' => $data,
            'dataTable' => $dataTable,
            'company_id' => $company_id,
            'client' => $client,
            'total' => $total
        ]);
    }

    public function actionEffort($id = null, $duration = 1, $company_id = null, $date = null, $client = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        $startTime = strtotime($date);
        if ($duration == 1) {
            for ($i = 6; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 7) {
            for ($i = 8; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i week", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j week", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 30) {
            for ($i = 12; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i month", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j month", $startTime));
                $dates[] = $betDates;
            }
        } else {
            for ($i = 12; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i year", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j year", $startTime));
                $dates[] = $betDates;
            }
        }

        $data = [];
        foreach ($dates as $d) {
            $q = ProjectStatus::getDailyTimeQuery($d, $company_id, $client);
            if (! empty($id)) {
                $q->andWhere([
                    's.project_id' => $id
                ]);
            }
            $d0 = $d[0];

            $data['a'][$d0] = floor($q->sum('work_time') / 3600);
            $q->andWhere([
                's.type_id' => ProjectStatus::TYPE_MAINTENANCE
            ]);
            $data['m'][$d0] = floor($q->sum('work_time') / 3600);
            $data['d'][$d0] = $data['a'][$d0] - $data['m'][$d0];
        }

        return $this->render('effort', [
            'id' => $id,
            'data' => $data,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id,
            'client' => $client
        ]);
    }

    public function actionPc($duration = 1, $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-' . ($duration - 1) . ' days'));
        }

        $d_end = new \DateTime($date);

        // Cannot add +1 day in end_date for daily record
        if ($duration > 1) {
            $d_end->modify('+' . $duration . ' day');
        }
        $asc_dates = [];

        $asc_dates[] = $date;
        $asc_dates[] = $d_end->format('Y-m-d');
        $dep = Department::findByTitle('PC');
        if ($dep == null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $pcs = $dep->getUsers();

        $series = [];

        foreach ($pcs->each() as $pc) {
            $series[$pc->id]['id'] = $pc->id;
            $series[$pc->id]['name'] = $pc->linkify() . $pc->getPresent();
            $series[$pc->id]['projects'] = $pc->getProjectsManagedActive()->count();
            $series[$pc->id]['releases'] = $pc->myReleases($asc_dates)->count();
            $series[$pc->id]['TR'] = Request::getManaged($pc->id, $asc_dates)->count();
            $series[$pc->id]['new'] = Invoice::getExpectedTotal($asc_dates, $company_id, $pc->id);
            $series[$pc->id]['paid'] = Invoice::totalPaidonDays($asc_dates, $company_id, $pc->id);

            $q = Task::getTasksPerUsersQuery($asc_dates, null, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('estimated_time') / 3600);

            // $series[$pc->id]['New (Count)'] = $cn;
            $series[$pc->id]['New (Hours)'] = $hn;

            // Completed
            $q = Task::getTasksPerUsersQuery($asc_dates, Task::STATE_UNDERREVIEW, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            // $series[$pc->id]['Completed (Count)'] = $cn;
            $series[$pc->id]['Completed (Hours)'] = $hn;

            $series[$pc->id]['hourly'] = $hn ? round($series[$pc->id]['paid'] / $hn, 2) : 0;

            $q = ProjectStatus::getDailyTimeQuery($asc_dates, $company_id, null, $pc->id);

            // $cn = $q->count();
            $hn = floor($q->sum('work_time') / 3600);

            // $series[$pc->id]['Status (Count)'] = $cn;
            $series[$pc->id]['Status (Hours)'] = $hn;

            // Pending
            $q = Task::getTasksPerUsersQuery($asc_dates, Task::STATE_INPROGRESS, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('estimated_time') / 3600);

            // $series[$pc->id]['Pending (Count)'] = $cn;
            $series[$pc->id]['Pending (Hours)'] = $hn;
        }
        $pcInvoiceData = new ArrayDataProvider([
            'allModels' => $series
        ]);

        return $this->render('pc', [
            'series' => $pcInvoiceData,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionQa($duration = '1', $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $days = ($duration - 1);
        $asc_dates = [];

        $asc_dates[] = date('Y-m-d', strtotime("-$days days", strtotime($date)));
        $asc_dates[] = $date;

        $qas = Department::findByTitle('QA')->getUsers();

        $series = [];

        foreach ($qas->each() as $qa) {
            $series[$qa->id]['id'] = $qa->id;
            $series[$qa->id]['name'] = $qa->linkify() . $qa->isPresent;

            $q = Request::getTestRequestPerUsersQuery($asc_dates, null, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['New (Count)'] = $cn;
            $series[$qa->id]['New (Hours)'] = $hn;

            // Completed
            $q = Request::getTestRequestPerUsersQuery($asc_dates, Request::STATE_COMPLETED, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['Completed (Count)'] = $cn;
            $series[$qa->id]['Completed (Hours)'] = $hn;

            $q = ProjectStatus::getDailyTimeQuery($asc_dates, $company_id, null, null, $qa->id);

            $cn = $q->count();
            $hn = floor($q->sum('work_time') / 3600);

            $series[$qa->id]['Status (Count)'] = $cn;
            $series[$qa->id]['Status (Hours)'] = $hn;

            // Pending
            $q = Request::getTestRequestPerUsersQuery($asc_dates, Request::STATE_INPROGRESS, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['Pending (Count)'] = $cn;
            $series[$qa->id]['Pending (Hours)'] = $hn;
        }
        $pcInvoiceData = new ArrayDataProvider([
            'allModels' => $series
        ]);

        return $this->render('qa', [
            'series' => $pcInvoiceData,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionMilestone($duration = "7", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" -$i days", strtotime($date)));
        }

        $asc_dates = array_reverse($dates);

        $searchModel = new MilestoneSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(m.created_on)',
            $dates
        ]);
        $dataProvider->query->andFilterWhere([
            'm.company_id' => $company_id
        ]);
        $data = [];
        foreach ($asc_dates as $d) {
            $data['new'][$d] = (int) Milestone::getNewMilestones($d, $company_id, 0);
            $data['extended'][$d] = (int) Milestone::getNewMilestones($d, $company_id, 1);
            $data['completed'][$d] = (int) Milestone::getCompletedMilestoneAmount($d, $company_id);
            $data['failed'][$d] = (int) Milestone::getFailedMilestoneAmount($d, $company_id);
        }

        $model = new Milestone();

        return $this->render('milestone', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'data' => $data,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionPerformance($duration = "30", $company_id = null, $id = null)
    {
        $date = date('Y-m-d');

        $startDate = date('Y-m-d', strtotime('-' . $duration . ' days'));

        $searchModel = new ProjectSearch();

        $query = Project::find()->alias('t')
            ->cache()
            ->joinWith('type as ty')
            ->joinWith('company as c')
            ->joinWith('projectStatuses as ps');

        $query->select([
            't.*',
            'SUM(ps.work_time) as work_time'
        ]);
        $query->groupBy('ps.project_id');
        $query->orderBy('work_time DESC');

        $query->onCondition([
            '>',
            'date',
            $startDate
        ]);

        $query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
                // Project::STATE_MAINTANCE
            ]
        ]);

        $query->orderBy('t.state_id ASC');

        $query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        if ($id != null) {
            $query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }

        // Project::logQuery($query);

        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);
        if (($searchModel->load(Yii::$app->request->queryParams) /* && $searchModel->validate() */)) {

            $query->andFilterWhere([
                't.client_id' => $searchModel->client_id,
                't.is_public' => $searchModel->is_public,
                't.lead_id' => $searchModel->lead_id,
                't.old_project_id' => $searchModel->old_project_id,
                't.state_id' => $searchModel->state_id,
                't.progress_id' => $searchModel->progress_id
            ]);

            $query->andFilterWhere([
                'like',
                't.id',
                $searchModel->id
            ])
                ->andFilterWhere([
                'like',
                't.title',
                $searchModel->title
            ])
                ->andFilterWhere([
                'like',
                'c.title',
                $searchModel->company_id
            ])
                ->andFilterWhere([
                'manager_id' => $searchModel->manager_id
            ])
                ->andFilterWhere([
                'like',
                't.planned_end_date',
                $searchModel->planned_end_date
            ])
                ->andFilterWhere([
                'like',
                'ty.title',
                $searchModel->type_id
            ])
                ->andFilterWhere([
                'like',
                't.actual_end_date',
                $searchModel->actual_end_date
            ])
                ->andFilterWhere([
                'like',
                't.avg_rate',
                $searchModel->avg_rate
            ])
                ->andFilterWhere([
                'like',
                't.created_on',
                $searchModel->created_on
            ]);
        }

        $dataProvider->pagination->pageSize = 100;

        return $this->render('performance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id,
            'duration' => $duration,
            'date' => $date
        ]);
    }

    public function actionAssignment($minhours = 0, $maxhours = 8, $company_id = null)
    {
        $projects = Project::find()->where([
            'git_enabled' => false
        ]);
        $users = [];
        $finalUsers = [];

        if (empty($maxhours)) {
            $maxhours = 8;
        }

        foreach ($projects->each() as $project) {
            // getting unique team-users of each project
            $users += ArrayHelper::index($project->getTeamListQuery()->all(), 'id');
        }
        foreach ($users as $user) {

            $gitProjects = $user->getPmsProjects()->andWhere([
                't.git_enabled' => true
            ]);
            // if user is in project having git_enabled true then skip the user
            if ($gitProjects->count() != 0) {
                continue;
            }
            array_push($finalUsers, $user->id);
        }

        if ($minhours > $maxhours) {
            $minhours = $maxhours;
        }
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->joinWith([
            'profile as p'
        ]);

        $dataProvider->query->joinWith([
            'tasks as t'
        ]);

        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW
            ]
        ]);
        $dataProvider->query->orWhere([
            't.id' => null
        ]);

        $dataProvider->query->groupBy('u.id');
        $dataProvider->query->select([
            'u.*',
            'COUNT(t.id) as task_count',
            'SUM(t.estimated_time) as work_time'
        ]);
        $dataProvider->query->orderBy('`work_time` ASC');
        $dataProvider->query->having([
            'task_count' => 0
        ]);

        if (! empty($minhours)) {
            $dataProvider->query->orHaving([
                'between',
                'work_time',
                ($minhours * 3600),
                ($maxhours * 3600)
            ]);
        } else {
            $dataProvider->query->orHaving('`work_time` < ' . (3600 * $maxhours));
        }

        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        // Except external users (having rank id = 1)
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            '!=',
            'r.rank_id',
            1
        ]);
        // Except users of Director role (having role id = 1)
        $dataProvider->query->andWhere([
            '!=',
            'u.role_id',
            1
        ]);
        // remove users having git_enabled false projects
        $dataProvider->query->andWhere([
            'not in',
            'u.id',
            $finalUsers
        ]);
        if (! empty($company_id)) {
            $dataProvider->query->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        // $dataProvider->pagination->pageSize = 50;

        // User::logQuery($dataProvider->query);
        // exit();

        return $this->render('assignment', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'maxhours' => $maxhours,
            'minhours' => $minhours
        ]);
    }

    public function actionTimer()
    {
        $model = new Timer();
        $searchModel = new TimerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $this->updateMenuItems();
        return $this->render('timer', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionReminder($id = null)
    {
        if ($id != null) {
            $model = User::findOne($id);

            if ($model != null) {
                $model->sendTimerReminder();
                Yii::$app->session->setFlash('success', 'Reminder sent successfully.');
            }
        } else {
            $presentQuery = Record::getPresent();
            if ($presentQuery->count() > 0) {
                foreach ($presentQuery->each() as $present) {
                    if ($present->user != null && $present->user->state_id == User::STATE_ACTIVE) {
                        if ($present->user->profile != null && $present->user->todayTimer == null) {

                            $present->user->sendTimerReminder();
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Reminders sent successfully.');
            }
        }
        return $this->redirect([
            'timer'
        ]);
    }

    public function actionStopAll()
    {
        $timers = Timer::find()->where([
            'state_id' => Timer::STATE_START
        ]);

        if ($timers != null) {
            foreach ($timers->each() as $timer) {
                $timer->stopTimer();
            }
        }
        return $this->redirect([
            'timer'
        ]);
    }

    public function actionClient($company_id = null)
    {
        return $this->render('client', [
            'company_id' => $company_id
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    public function actionMissingRelease($company_id = null, $id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null)
    {
        $query = ReleaseSheetItem::find()->alias('r')
            ->select('r.project_id')
            ->distinct();
        $query->where([
            'r.state_id' => ReleaseSheetItem::STATE_PENDING
        ])->andWhere([
            '>=',
            'r.release_date',
            date('Y-m-d')
        ]);
        if ($platform_id != null) {
            $query->andWhere([
                'r.platform_id' => $platform_id
            ]);
        }
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('projectPlatforms as pl');
        $dataProvider->query->andFilterWhere([
            'pl.type_id' => $platform_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
                // Project::STATE_MAINTANCE
            ]
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.id',
            $query
        ]);
        if ($id != null) {
            $dataProvider->query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $dataProvider->query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination->pageSize = 100;

        return $this->render('missing-release', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    public function actionMissingWork($date = null, $duration = "1", $company_id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $fromTime = strtotime($date);

        $dateStart = date('Y-m-d', strtotime('-' . $duration . ' days', $fromTime));

        $query = Task::find()->select('project_id')->distinct();

        $query->where([
            'in',
            'state_id',
            [
                Task::STATE_FIXED,
                Task::STATE_UNDERREVIEW
            ]
        ]);
        $query->andWhere([
            'between',
            'DATE(end_date)',
            $dateStart,
            $date
        ]);

        $searchModel = new ProjectSearch();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('projectPlatforms as pl');
        $dataProvider->query->andFilterWhere([
            'pl.type_id' => $platform_id
        ]);
        $dataProvider->query->andFilterWhere([
            'pl.state_id' => ProjectPlatform::STATE_ACTIVE
        ]);
        $dataProvider->query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
            ]
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.id',
            $query
        ]);

        $dataProvider->query->andWhere([
            'not in',
            't.client_id',
            [
                '1'
            ]
        ]);

        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        return $this->render('missing-work', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'duration' => $duration,
            'company_id' => $company_id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'date' => $date,
            'dateStart' => $dateStart,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {

            case 'timer':
                {
                    $this->menu['reminder'] = [
                        'label' => '<span class="glyphicon glyphicon-send"></span>',
                        'title' => Yii::t('app', 'Send Reminder'),
                        'url' => [
                            'reminder'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['stop-all'] = [
                        'label' => '<span class="glyphicon glyphicon-stop"></span>',
                        'title' => Yii::t('app', 'Stop All'),
                        'url' => [
                            'stop-all'
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;

            default:
            case 'view':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                    ];
                }
        }
    }
}
