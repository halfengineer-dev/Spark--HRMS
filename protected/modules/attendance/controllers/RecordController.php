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

namespace app\modules\attendance\controllers;

use Mpdf\Mpdf;
use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\models\User;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\search\Record as RecordSearch;
use app\modules\company\models\Company;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\employee\models\Profile;
use function GuzzleHttp\json_encode;
use app\models\EmailQueue;
use app\modules\attendance\models\Machine;

/**
 * RecordController implements the CRUD actions for Record model.
 */
class RecordController extends TController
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
                            'clear',
                            'delete',
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'add',
                            'view',
                            'update',
                            'ajax',
                            'sheet',
                            'today',
                            'export',
                            'mark',
                            'download-pdf',
                            'sync-attendence',
                            'index',
                            'calendar',
                            'report',
                            'monthly-report',
                            'calendar-events',
                            'preview-report'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                        return User::hasRole("Manager");
                        }
                    ],
                    [
                        'actions' => [
                            
                            'view'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Record models.
     *
     * @return mixed
     */
 
    
    public function actionIndex($cid = null)
    {
        $model = new Record();
        $searchModel = new RecordSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);   
        $companies = Company::findActive()->all();
        $this->updateMenuItems();
        if (! empty($companies)) {
            $get = Yii::$app->request->get('id');
            $model->company_id = $get;
     
            if (empty($get)) {
                $model->company_id=1;
            }
            return $this->render('companies', [
                'model' => $model,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider        
            ]);
        } else {
            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                
            ]);
        }
  
    } 

    /**
     * Displays a single Record model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {

        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Record model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new Record();
        $model->loadDefaultValues();
        $model->state_id = Record::STATE_PRESENT;
        
        /*
         * if (is_numeric($id)) {
         * $resume = Resume::findOne($id);
         * if ($resume)
         * $model->id = $id;
         * else
         * throw new NotFoundHttpException('The requested resume does not exist.');
         * }
         */
        
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'user_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }
    
    public function actionCalendar()
    {
        $events = [];
        $now = strtotime(date('Y-m', strtotime('last month')));
        $month_end = date('Y-m-t', strtotime('+ 1 month'));
        $month_start = date('Y-m-d', $now);
        
        // leave
        $leaves = LeaveRequest::findActive(LeaveRequest::STATE_APPROVED)->orwhere([
            'between',
            'start_date',
            $month_start,
            $month_end
        ]);
    
        if($leaves !=null){
            foreach ($leaves->each() as $key => $day) {
                $dates = explode(',', $day->start_date);
                foreach ($dates as $date) {
                    $date = trim($date);
                    if ($day->createdBy != null && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                        
                        $dept = $day->createdBy->department;
                        $full_name = $day->createdBy->full_name;
                        
                        if ($dept != null) {
                            $name = $full_name . ' [' . $dept . ']';
                        } else {
                            $name = $full_name;
                        }
                        
                        if ($day->is_halfday == 1) {
                            $title = $name . ' (HD)';
                        } elseif ($day->is_shortleave == 1) {
                            $title = $name . ' (SL)';
                        } else {
                            $title = $name;
                        }
                        
                        $events[] = [
                            'title' => $title,
                            'start' => $date,
                            'url' => $day->getUrl(),
                            'backgroundColor' => $this->getColor($day->state_id)
                        ];
                    }
                }
            }
        }
    
        // holiday
        $holidays = Holiday::find()->where([
            'between',
            'day',
            $month_start,
            $month_end
        ]);
        if($holidays){
            foreach ($holidays->each() as $key => $day) {
                $dates = explode(',', $day->day);
                foreach ($dates as $date) {
                    if (strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                        $events[] = array(
                            'title' => 'Holiday : ' . $day->title,
                            'start' => $date,
                            'url' => $day->getUrl()
                        );
                    }
                }
            }
        }
      
        // attendance
        $attendances = Record::find()->where([
            'day' => date('Y-m-d')
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_UNAPPROVED_HD
            ]
        ]);
        
        if($attendances != null){
            foreach ($attendances->each() as $key => $day) {   
                $user = $day->createdBy;
                if ($user != null && $user->state_id == User::STATE_ACTIVE) {
                    
                    if (strtotime($day) >= strtotime($month_start) && strtotime($day) <= strtotime($month_end)) {
                        
                        if ($day->state_id == Record::STATE_UNAPPROVED_HD) {
                            $events[] = array(
                                'title' => $day->user->full_name . ' (H)' . "[" . $day->user->department . "]",
                                'start' => $day->day,
                                'url' => $day->getUrl(),
                                'backgroundColor' => "#ff4c4c"
                            );
                        } else {
                            $events[] = array(
                                'title' => $day->user->full_name . " [" . $day->user->department . "]",
                                'start' => $day->day,
                                'url' => $day->getUrl(),
                                'backgroundColor' => "#ff4c4c"
                            );
                        }
                    }
                }
            }
        }
     
        $this->updateMenuItems();
        return $this->render('calendar', [
                'events' => $events
        ]);
    }
    
    public function getColor($id)
    {
       
        $colors = array(
            LeaveRequest::STATE_PENDING => "#33a2ff",
            LeaveRequest::STATE_APPROVED => "#00C957",
            LeaveRequest::STATE_CANCELLED => "#808080",
            LeaveRequest::STATE_REJECTED => "#FF7F00"
        );
        
        $values = array_values($colors);
        return $values[$id % count($values)];
    }
    

    /**
     * Updates an existing Record model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }
    
    public function actionReport($id)
    {
        if(!empty($id)){
            if(($model = User::findOne($id)) !== null){
                $profile = Profile::find()->where([
                    'resume_id' => $id
                ])->one();
            }else{
                throw new NotFoundHttpException('The requested page does not exist.');
            }
        }
        

       return  $this->render('report', [
            'model' => $model,
            'profile' => $profile
        ]);
    }
    /**
     * Deletes an existing Record model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if (\yii::$app->request->post()) {
            $model->delete();
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    /**
     * Truncate an existing Record model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Record::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Record::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Record Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Record model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Record the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Record::findOne($id)) !== null) {
            
            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {
            
            case 'add':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'index':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                 /*    $this->menu['attendance'] = [
                        'label' => '<span class="glyphicon glyphicon-download"> Attendance Sheet</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'sheet'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    
                    $this->menu['export'] = array(
                        'label' => '<span class="glyphicon glyphicon-file">Export Monthly Sheet</span>',
                        'title' => Yii::t('app', 'Export'),
                        'url' => [
                            'export',
                            'export' => 1
                         ] 
                    );
                    $this->menu['mark'] = [
                        'label' => '<span class="glyphicon glyphicon-download"> Mark Attendance</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'mark'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    
                    $this->menu['today'] = [
                        'label' => '<span class="glyphicon glyphicon-download"> Today Attendance</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'today'
                        ]
                        // 'visible' => User::isAdmin ()
                    ]; 
                    $this->menu['calendar'] = [
                        'label' => '<span class="glyphicon glyphicon-calendar"></span>',
                        'title' => Yii::t('app', 'Calendar'),
                        'url' => [
                            'calendar'
                        ],
                        'visible' => User::isAdmin ()
                    ]; */
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete all items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                
                }
                break;
            case 'calendar':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                'visible' => User::hasRole('Manager')
                    ];
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'export':
                {
                    $this->menu['index'] = [
                        'label' => '<i class="fa fa-print"></i> ' . Yii::t('app', 'Export'),
                        'title' => 'Export',
                        'url' => [
                          'export' 
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
          
            default:
                
            case 'view':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['report'] = [
                        'label' => '<span class="glyphicon glyphicon-file">Attendance Report</span>',
                        'title' => Yii::t('app', 'Attendance Report'),
                        'url' => [
                            'report',
                            'id' => $model->user_id
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }

    public function actionSheet($id = null)
    {
        $model = new Record();
        
        $date = date('Y-m-d');
        $user_ids=[];
        $users = User::findActive()->orderBy([
                'full_name' => SORT_ASC
            ])->all();
            
            $model->day = date('Y-m-d');
            $company = Company::findOne([
                'state_id' => Company::STATE_ACTIVE
            ]);
            $get = \yii::$app->request->get();
            if ($id) {
                $company = Company::findOne($id);
                $profile = Profile::findActive()->andWhere([
                    'company_id' => $id
                ]);
                
                if(!empty($profile)){
                    foreach($profile->each() as $user){
                        $user_ids[] = $user->resume_id;
                    }
                }
                $users = User::findActive()->andWhere([
                    'in',
                    'id',
                    $user_ids
                ])->orderBy([
                    'full_name' => SORT_ASC
                ])->all();
            }
            
            $fileName = 'Attendance Sheet';          
            if (\yii::$app->request->isAjax && $model->load($get)) {
                 \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                 return TActiveForm::validate($model);
            }
            if( $model->load($get)){
                $date = $get['Record']['day'];
            }
       
            return $this->render('template', [
                'date' => $date,
                'users' => $users,
                'company_name' => $company->title,
                'model' =>$model
            ]);
          
    }
    public function actionDownloadPdf($date){
      
        $model = new Record();
       // $date = date('Y-m-d');
        $users = User::findActive(
            User::STATE_ACTIVE
            )->orderBy([
                'full_name' => SORT_ASC
            ])->all();
            $company = Company::findOne([
                'state_id' => Company::STATE_ACTIVE
            ]);
            
        $mpdf=new mPDF();
        $mpdf->WriteHTML($this->renderPartial('pdf_sheet',[
            'date' => $date,
            'users' => $users,
            'company_name' => $company->title,
            'model' =>$model,
        ]));
       
        $mpdf->Output('MyPDF.pdf', 'D');
    }
    public function actionToday($id = null, $email = null)
    { 
       $model = new Record();
        if ($id === null) {
            $id = Company::findActive()->one();
        }
        $model->day = date('Y-m-d');
        if (isset($_GET['Attendance']['day'])) {
            $model->day = $_GET['Attendance']['day'];
        }
        $output = $this->previewReport($model->day, $id, true, $email);
       
        return $this->render('today-report', [
            'model' => $model,
            'output' => $output,
            'id' => $id
            ]);
    }
    
    public function previewReport($date = null, $company_id, $ret = false, $email = null)
    {
        $company_name = null;
        $company = Company::findActive()->andWhere([
            'id' => $company_id
        ])->one();
        
        if ($company != null) {
            $company_name = $company->title;
        }
        if ($date != null) {
            $day = $date;
        } else {
            $day = date('Y-m-d');
        }
        $users = Record::find()->alias('r')->joinWith('user as u')
        ->where(['r.day'=> $day])
        ->andWhere([
            'not in',
            'r.state_id',
            [Record::STATE_PRESENT]
        ])
        ->orderBy([
            'u.full_name' => SORT_ASC
        ]);
   
        $data = [
            'date' => $day,
            'users' => $users,
            'company_name' => $company->title
        ];
        
        $output = $this->renderPartial('today', [
            'date' => $date,
            'users' => $users,
            'company_name' => $company->title
        ]);
        
        if ($email) {
            
            $to = Yii::$app->user->identity->email;
            $from =  Yii::$app->user->identity->email;
            $subject = "Todays Absent Users";
            $message = \yii::$app->view->renderFile('@app/modules/attendance/template/today-report.php', [
                'data' => $data
            ]);
            EmailQueue::add([
                'from' => $from,
                'to' => $to,
                'subject' => $subject,
                'html' => $message
            ], true);
            Yii::$app->session->setFlash('success', 'Email Send Successfully');
        }
        if ($ret)
            return $output;
    }
    
    
    public function actionExport($id = null)
    {
        $this->updateMenuItems('export');
        $month = date('m', strtotime("last month"));
        $year = date('Y', strtotime("last month"));
        
        $get = Yii::$app->request->get();
  
        if (isset($get['date'])) {
            $ndate = $get['date'] . '-01';
            $month = date('m', strtotime($ndate));
            $year = date('Y', strtotime($ndate));
        }
        
        $users = User::findActive();
        $result = [];
        $data =[];
        $user_ids =[];
        if ($id) {
            $company = Company::findOne($id);
            $profile = Profile::findActive()->andWhere([
                'company_id' => $id
            ]);
            
            if(!empty($profile)){
                foreach($profile->each() as $user){
                    $user_ids[] = $user->resume_id;
                }
            }
            $users = $users->andWhere([
                'in',
                'id',
                $user_ids
            ])->orderBy([
                'full_name' => SORT_ASC
            ]);
        }
       
        foreach($users->each() as $user){    
            $bank_account = '';
            $result['emp_code'] = $user->profile != null ? $user->profile->emp_code : "";
            $result['full_name']= $user->full_name;
            $result['date_of_birth']= $user->profile != null ? $user->profile->date_of_birth : "";
            $result['joining_date']= $user->profile != null ? $user->profile->joining_date : "";
            $result['Department'] = $user->department != null ? $user->department : null;
            $result['Designation'] =  $user->profile != null ? $user->profile->designation : "Trainee";
            $result['Current Status'] = (!empty($user->getUserExit(true))) ? "Resigned" : $user->getState();
            if ($user->isAfterJoinDate($year,$month)){
                $result['Current Status'] = "New Joinee";
            }
            $number = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            for ($i = 1; $i <= $number; $i ++) {
                
                $mark = null;
                $state = $user->getAttandanceState($i, $month, $year, $user->id);
                if ($state == "P") {
                    $attendance = $user->getAttendanceModel($i, $month, $year);
                    if ($attendance != null && $attendance->isDelayed()) {
                        
                        $start = date_create($attendance->getTotalTime());
                        $end = date_create("09:30:00");
                        $diff = date_diff($end, $start);
                        
                        $hours = $diff->h !== 0 ? $diff->h . " hour(s) " : null;
                        $mins = $diff->i !== 0 ? $diff->i . " mins" : null;
                        
                        $time = $hours . $mins;
                        
                        $mark = " ( " . $time . " less )";
                    }
                }
                $result[$i] = $state . $mark;
            }
            
            $result['Present'] = $user->getPresentDays($month, $year);
            $result['WeeklyOff'] = $user->getWeeklyOff($month, $year);
            $result['OfficialOff'] = $user->getOfficialOff($month, $year);
            $result['Leaves'] = $user->getTotalLeaves($month, $year);
            $result['ExtraPayable'] = $user->getExtraPayable($month, $year);
            $result['ExtraNotPayable'] = $user->getExtraNotPayable($month, $year);
            $result['Total Days Of Month'] = $user->getTotalDays($month, $year);
            $salary = $user->lastSalary();
            $result['Salary'] = $salary != null ? $salary->basic : "";
            $result['Bank Account'] = "";
            if($user->profile != null){  
                $count = $user->profile->getBanks()->count();
                if(!empty($user->profile->banks && $count > 1)){
                    $i = 1;;
                    foreach($user->profile->banks as $userBank){
                        $bank_account .= $userBank->name;
                        if ($count != $i) {
                            $bank_account .= ', ';
                        }
                        ++ $i;
                    }
                }
                $result['Bank Account'] = $bank_account;
            }
            $result['CTC'] = $salary != null ? $salary->ctc : "";
            $data[] = $result;         
        }
        $searchModel = [];
        
        return $this->render('export', [
             'items' => $data,
             'searchModel' => $searchModel
        ]);          
    }

    public function actionSyncAttendence($date = null)
    {
        Record::syncAttendence($date);
        return  $this->redirect([
            'index'
        ]);
    }
    
    public function actionMark($date = null, $user_id = null, $cid = null)
    {
        $model = new Record();
        $searchModel = new RecordSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        $get = Yii::$app->request->get();
        if (isset($get['sync'])) {
            return $this->redirect([
                'sync-attendence',
                'date' => strtotime($get['Record']['day'])
            ]);
        }
        if (\yii::$app->request->isAjax && $model->load($get)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
  
        if (!empty($get)) {
            $model->company_id = $get['id'];
        }else{
            $model->company_id = 1;
        }
        if (isset($get['Record']['day'])) {
            $date = $get['Record']['day'];
            $model->day = $date;
            $model->setAttribute('day', $date);
        }
       if ($date != null) {
           $profile = Profile::findActive()->andWhere([
               'company_id' => $model->company_id
           ]);          
           if(!empty($profile)){
               foreach($profile->each() as $user){
                   $user = User::findOne([
                       'id' => $user->resume_id,
                       'state_id' =>User::STATE_ACTIVE
                   ]);
                   if(!empty($user)){
                       Record::mark($date, $user);
                   }             
               }
           }
        } 
        
        return $this->render('mark', [
            'model' => $model,
            'date' => $date,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
  
    
    public function actionMonthlyReport($date, $user_id)
    {
     
        if($date != null)
            $date = date('Y-m-d', $date);
        
            if(!empty($user_id)){
                $user = User::findOne($user_id);
                if ($user == null) {
                    throw new NotFoundHttpException('The requested User does not exist.');
                }
            }
  
        return $this->render('monthly-report',[
            'date' => $date,
            'user_id' => $user_id
        ]);
    }
    public function actionCalendarEvents($date, $user_id)
    {
        $start_date = date('Y-m-d', $date);
        $end_date = date('Y-m-t', $date);
        
        $query = Record::find()->where([
            'user_id' => $user_id
        ])->andWhere([
            '>=',
            'day',
            $start_date
        ])->andWhere([
            '<=',
            'day',
            $end_date
        ]);
        $events =$query->all();
        
        foreach ($events as $event) {
            $data[] = [
                'title' => $event->getState() . ' ( ' . $event->getTotalWorkHours() . ' )',
                'start' => $event->day,
                'backgroundColor' => $this->getAttendenceColor($event->state_id)
            ];
        }
        echo json_encode($data);
    }
    public function getAttendenceColor($event)
    {
        $colors = array(
            Record::STATE_ABSENT => "red",
            Record::STATE_PRESENT => "black",
            Record::STATE_OFFICIAL_OFF => "",
            Record::STATE_LEAVE => "green",
            Record::STATE_HALFDAY => "blue",
            Record::STATE_SHORTLEAVE => "brown",
            Record::STATE_REVIEW => "orange"
        );
        
        $values = array_values($colors);
        return $values[$event % count($values)];
    }
    
    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids', []);
        $status = Record::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
