<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\controllers;

use Yii;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\search\Record as RecordSearch;
use app\components\TController;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use app\models\User;
use yii\web\HttpException;
use app\components\TActiveForm;
use app\components\TPdfWriter;
use app\modules\company\models\Company;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Url;
use Mpdf\Mpdf;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use yii\helpers\VarDumper;
use app\modules\employee\models\search\Profile as ProfileSearch;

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
                            'delete'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            // 'delete',
                            'ajax',
                            'mass',
                            'sheet',
                            'today',
                            'export',
                            'mark',
                            'download-pdf',
                            'sync-attendence',
                            'event'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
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
    public function actionIndex($state = null, $day = null)
    {
     
        $searchModel = new RecordSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $state, $day);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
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
                    $this->menu['attendance'] = [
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
                            'report'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-file">Clone</span>',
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

    public function actionSheet()
    {
        $model = new Record();
        
        $date = date('Y-m-d');
        
        $users = User::findActive(
            User::STATE_ACTIVE
            )->orderBy([
                'full_name' => SORT_ASC
            ])->all();
            
            
            $company = Company::findOne([
                'state_id' => Company::STATE_ACTIVE
            ]);   
            
            $fileName = 'Attendance Sheet';
            $get = \yii::$app->request->get();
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
    public function actionToday()
    {
        $date = date('Y-m-d h:i:s ');
        if (isset($_GET['Attendance']['day'])) {
            $date = $_GET['Attendance']['day'];
        }
     
        $users = Record::findActive()
            ->where(['day'=> date('Y-m-d')])
            ->orderBy([
                'id' => SORT_ASC
            ]);
            
            $company = Company::findOne([
                'state_id' => Company::STATE_ACTIVE
            ]);
           
            $data = [
                'date' => $date,
                'users' => $users,
                'company_name' => $company->title
            ];
            
            $mpdf = new TPdfWriter();
            $mpdf->WriteHTML($this->renderPartial('today', [
                'date' => $date,
                'users' => $users,
                'company_name' => $company->title
            ]));
            
            $fileName = 'Today Attendance';
            return $mpdf->Output();
            
            return $this->render('today', [
                'date' => $date,
                'users' => $users,
                'company_name' => $company->title
            ]);
    }
    
    public function actionExport()
    {
        $this->updateMenuItems('export');
        $searchModel = new ProfileSearch();  
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
             return $this->render('export', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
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
        $request = Yii::$app->request;
        $get = $request->get();
        
        if (isset($get['sync'])) {
            return $this->redirect([
                'sync-attendence',
                'date' => strtotime($get['Record']['day'])
            ]);
        }
        
        if (isset($get['Record']['day'])) {
            $date = $get['Record']['day'];
        }
        
        if ($date != null) {
            $users = User::findActive();
            
            foreach ($users->each() as $user) {
                Record::mark($date, $user);
            }
        }
        
        return $this->render('mark', [
            'model' => $model,
            'date' => $date,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionEvent($cid, $tid, $gid)
    {
        //TODO:start here
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '400',
            'count' => 0
        ];
        $card = AccessCard::find()->where([
            'card_id' => $cid,
            'state_id' => AccessCard::STATE_ACTIVE
        ])->one();
        if (empty($card)){
            $response['error'] = 'Not Allowed, AccessCard is not active';
            $response['status'] = '400';
            return $response;
        }
        $model = new Event();
        $model->user_id = $card->user_id;
        $model->created_by_id = $card->user_id;
        if (strcmp($tid, "/dev/input/event0") == 0) {
            $model->type_id = Event::TYPE_IN;
        } else {
            $model->type_id = Event::TYPE_OUT;
        }
        
        if($gid == 0){
            $model->machine_event_id = Event::GATE_ONE;
        }else{
            $model->machine_event_id = Event::GATE_TWO;
        }
        
        if ($card && $card->state_id == AccessCard::STATE_ACTIVE) {
            $model->state_id = Event::STATE_ALLOWED;
            $response['status'] = '200';
            $response['card'] = $card->toArray();
            
            $user=$card->user;
            if(!empty($user))
            {
                $response['card']['user']=$user->toArray();
            }
        } else {
            $model->state_id = Event::STATE_NOT_ALLOWED;
            $response['error'] = 'This operation is not allowed';
            $response['status'] = '400';
        }
        
        $query = Event::find()->where([
            'user_id' => $model->user_id,
            'type_id'=> $model->type_id,
        ])->andWhere([
            '>=',
            'created_on',
            date("Y-m-d H:i:s", strtotime("-60 seconds"))
        ]);
        $prev = $query->one();
        if (!empty($prev)){
            $response['prev'] = $prev;
        }else{
            $model->time = date('H:i:s');
            $model->date = date("Y-m-d");
            $model->save();
        }
         return $response;
    }
}