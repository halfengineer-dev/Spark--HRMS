<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\employee\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\employee\models\AwardEvent;
use app\modules\employee\models\AwardNominee;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\AwardNominee as AwardNomineeSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\employee\models\Award;
use yii\helpers\VarDumper;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\pms\models\Team;

/**
 * AwardNomineeController implements the CRUD actions for AwardNominee model.
 */
class AwardNomineeController extends TController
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
                            'approved',
                            'summary'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all AwardNominee models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AwardNomineeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single AwardNominee model.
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
     * Creates a new AwardNominee model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null)
    {
        $model = new AwardNominee();
        $model->loadDefaultValues();
        $model->state_id = AwardNominee::STATE_ACTIVE;

        if ($id && is_numeric($id)) {
            $post = AwardEvent::findOne($id);
            if ($post == null) {
                throw new NotFoundHttpException('The requested award event does not exist.');
            }
            $model->event_id = $id;
        }
        $model->recommended_by_id = Yii::$app->user->id;

        $model->checkRelatedData([
            'award_type_id' => AwardType::class,
            'created_by_id' => User::class,
            'employee_id' => Profile::class,
            'event_id' => AwardEvent::class,
            'recommended_by_id' => Profile::class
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
     * Updates an existing AwardNominee model.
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
     * Clone an existing AwardNominee model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new AwardNominee();
        $model->loadDefaultValues();
        $model->state_id = AwardNominee::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->event_id = $old->event_id;
        $model->award_type_id = $old->award_type_id;
        $model->employee_id = $old->employee_id;
        $model->recommended_by_id = $old->recommended_by_id;
        $model->attendance = $old->attendance;
        $model->review_rating = $old->review_rating;
        $model->overall_rating = $old->overall_rating;
        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id;
        $model->remark = $old->remark;
        // $model->created_on = $old->created_on;
        // $model->created_by_id = $old->created_by_id;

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
     * Deletes an existing AwardNominee model.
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
     * Truncate an existing AwardNominee model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = AwardNominee::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            AwardNominee::truncate();
        }
        \Yii::$app->session->setFlash('success', 'AwardNominee Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionApproved($id)
    {
        $nominee = $this->findModel($id);
        $model = new Award();
        $model->loadDefaultValues();
        $model->state_id = Award::STATE_ACTIVE;
        $model->type_id = $nominee->award_type_id;
        $model->employee_id = $nominee->employee_id;
        $model->period_id = $nominee->event->type_id;
        $model->title = $nominee->awardType->title;
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class,
            'type_id' => AwardType::class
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
        return $this->render('/award/add', [
            'model' => $model
        ]);
    }
    
    public function actionSummary($id, $date = null)
    {
        $models = [
            'Absent' => 'Absent Days',
            'Projects' => 'Projects',
            'Experience' => 'Experience',
            'Skills' => 'Skills',
            'Awards' => 'Awards',
            'Warnings' => 'Warnings',
            'Leaves' => 'Approved Leaves',
            'Hours' => 'Total Working Hours',
            'Salary' => 'Current Salary',
            'Tasks' => 'Tasks',
            'Tickets' => 'Tickets'
        ];
        
        $user = User::findOne($id);
        $dataArray = [];
        
        $week_start = date('Y-m-d');
        
        $month = date('Y-m-d', strtotime($week_start . ' -30 days'));
        
        $new = date('');
        
        $year = date('Y-m-d');
        
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;
            
            switch ($key) {
                
                case 'Absent':
                    $columns['Overall'] = $user->getAbsentDays($new, $year, true);
                    $columns['30 Days'] = $user->getAbsentDays($month, $year, true);
                    break;
                case 'Projects':
                    $columns['Overall'] = Team::myProjects($id)->count();
                    break;
                case 'Experience':
                    $columns['Overall'] = $user->getExperience();
                    break;
                case 'Skills':
                    $columns['Overall'] = $user->userSkills;
                    break;
                case 'Awards':
                    $columns['Overall'] = $user->profile ? $user->profile->getAwards()->count() : 0;
                    break;
                case 'Warnings':
                    $columns['Overall'] = $user->profile ? $user->profile->getWarnings()->count() : 0;
                    break;
                case 'Leaves':
                    $columns['Overall'] = $user->getApprovedLeaves($new, $year)->count();
                    $columns['30 Days'] = $user->getApprovedLeaves($week_start, $month)->count();
                    break;
                case 'Hours':
                    $columns['Overall'] = $user->getTotalWorkingHours($new, $year) != null ? $user->getTotalWorkingHours($new, $year) : 0;
                    $columns['30 Days'] = $user->getTotalWorkingHours($week_start, $month) != null ? $user->getTotalWorkingHours($week_start, $month) : 0;
                    break;
                case 'Salary':
                    if (User::isAdmin()) {
                        $columns['Overall'] = $user->lastSalary($new, $year);
                        $columns['30 Days'] = $user->lastSalary($week_start, $month);
                    }
                    break;
                case 'Tasks':
                    $columns['Overall'] = $user->getTask($new, $year)->count();
                    $columns['30 Days'] = $user->getTask($week_start, $month)->count();
                    break;
                case 'Tickets':
                    $columns['Overall'] = $user->getTickets($new, $year)->count();
                    $columns['30 Days'] = $user->getTickets($week_start, $month)->count();
                    break;
            }
            $dataArray[] = $columns;
        }
        
        return $this->render('userPerformance', [
            'items' => $dataArray,
            'month' => $month,
            'user' => $user
        ]);
    }

    /**
     * Finds the AwardNominee model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AwardNominee the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = AwardNominee::findOne($id)) !== null) {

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
                    $this->menu['index'] = [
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
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete these items?"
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
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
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
                        ],
                        'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                    ];
                    if ($model != null) {
                        $this->menu['approved'] = [
                            'label' => '<span class="glyphicon glyphicon-ok"></span> Award',
                            'title' => Yii::t('app', 'Approved'),
                            'url' => $model->getUrl('approved'),
                            'visible' => (User::hasDepartment('HR') || User::hasRankGreaterThan('9000')) && $model->state_id == AwardNominee::STATE_APPROVED
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                        ];
                    }
                }
        }
    }
}
