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
namespace app\modules\overtime\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\overtime\models\Record;
use app\modules\overtime\models\search\Record as RecordSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\overtime\models\Employee;
use app\components\TPdfWriter;
use yii\data\ActiveDataProvider;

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
                            'clone',
                            'ajax',
                            'select-employees',
                            'add-request',
                            'download',
                            'get-invited-employees',
                            'get-requested-employees'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRankGreaterThan(5000);
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'view',
                            'ajax',
                            'add-request'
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
     * Lists all Record models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RecordSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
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
        $model->state_id = Record::STATE_NEW;
        $model->checkRelatedData([
            'created_by_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl('select-employees'));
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
     * Clone an existing Record model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Record();
        $model->loadDefaultValues();
        $model->state_id = Record::STATE_NEW;

        // $model->id = $old->id;
        $model->title = $old->title;
        $model->date = $old->date;
        $model->description = $old->description;
        // $model->state_id = $old->state_id;
        $model->type_id = $old->type_id;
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
     * Provides list of Employees to add to Record
     *
     * @param integer $id
     * @throws NotFoundHttpException
     * @return \yii\web\Response|string
     */
    public function actionSelectEmployees($id)
    {
        if (is_numeric($id)) {
            $model = Record::findOne($id);
            if ($model == null) {
                throw new NotFoundHttpException('The requested record does not exist.');
            }
            if ($model->state_id != Record::STATE_NEW) {
                throw new NotFoundHttpException('Add employees is not allowed in this state');
            }
        }

        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'state_id' => User::STATE_ACTIVE
        ]);

        $subQuery = Employee::find()->select('user_id')->where([
            'record_id' => $id
        ]);
        $dataProvider->query->andWhere([
            'not',
            [
                'id' => $subQuery
            ]
        ]);

        $post = \yii::$app->request->post();

        if (isset($post['Record']) && isset($post['Record']['ids'])) {
            $employeeIds = ($post['Record']['ids']);

            if (! empty($employeeIds)) {
                foreach ($employeeIds as $employeeId) {
                    $new = new Employee();
                    $new->loadDefaultValues();
                    $new->state_id = Employee::STATE_INVITED;
                    $new->record_id = $id;
                    $new->user_id = $employeeId;
                    $new->duration_type = Employee::DURATION_FULL_DAY;
                    $user = User::findOne($employeeId);
                    $user_roaster = $user->profile->getCurrentRoaster();
                    $new->is_payable = $user_roaster->is_payable;
                    $new->save();
                }
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems();
        return $this->render('select-employees', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Provides option to create request for extra-working day
     *
     * @param integer $id
     * @return array|array[]|\yii\web\Response|string
     */
    public function actionAddRequest($id)
    {
        $model = new Employee();
        $model->loadDefaultValues();
        $record = $this->findModel($id);
        if ($record) {
            $model->record_id = $id;
        }
        $model->state_id = Employee::STATE_REQUESTED;
        $model->user_id = \Yii::$app->user->identity->id;
        $model->type_id = Employee::TYPE_REQUESTED;
        $user = User::findOne($model->user_id);
        $user_roaster = $user->profile->getCurrentRoaster();
        $model->is_payable = $user_roaster->is_payable;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add-request', [
            'model' => $model
        ]);
    }

    /**
     * Downloads the confirmed users list
     *
     * @param integer $id
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        $users = Employee::find()->where([
            'record_id' => $id
        ])->andWhere([
            'in',
            'state_id',
            [
                Employee::STATE_CONFIRMED,
                Employee::STATE_INVITED
            ]
        ]);

        $mpdf = new TPdfWriter();
        $mpdf->WriteHTML($this->renderPartial('pdf_sheet', [
            'users' => $users,
            'model' => $model,
            'id' => $id
        ]));
        $filename = 'Employee-Sheet' . date('Y-m-d', strtotime($model->date)) . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
    }

    public function actionGetInvitedEmployees()
    {
        $query = Employee::getInvitedEmployees();
        $searchModel = new Employee();
        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);
        return $this->render('/employee/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionGetRequestedEmployees()
    {
        $query = Employee::getInvitedEmployees(Employee::TYPE_REQUESTED);
        $searchModel = new Employee();
        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);
        return $this->render('/employee/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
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
                        ],
                        'visible' => User::hasRankGreaterThan(5000)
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
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['add-request'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Request',
                            'title' => Yii::t('app', 'Add Request'),
                            'url' => $model->getUrl('add-request', $model->id),
                            'visible' => $model->canAddRequest()
                        ];
                        $this->menu['download'] = [
                            'label' => '<span class="glyphicon glyphicon-download"></span> Download',
                            'title' => Yii::t('app', 'Download List'),
                            'url' => $model->getUrl('download', $model->id),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasRankGreaterThan(10000)
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasRankGreaterThan(10000)
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasRankGreaterThan(10000)
                        ];
                    }
                }
        }
    }
}
