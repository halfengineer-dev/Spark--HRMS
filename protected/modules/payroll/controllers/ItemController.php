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
namespace app\modules\payroll\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\payroll\models\Head;
use app\modules\payroll\models\Item;
use app\modules\payroll\models\search\Item as ItemSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\employee\models\Profile;
use app\modules\payroll\models\SalarySlip;
use yii\helpers\VarDumper;

/**
 * ItemController implements the CRUD actions for Item model.
 */
class ItemController extends TController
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
                            'clone',
                            'ajax',
                            'mass',
                            'ctc',
                            'add-extra-amount',
                            'sync'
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
     * Lists all Item models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Item model.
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

    public function actionCtc()
    {
        $model = new Item();
        $post = \yii::$app->request->post();
        if ($model->load($post)) {
            if ($model->employee_id != null && $model->month != null) {
                return $this->redirect([
                    'add',
                    'id' => $model->employee_id,
                    'date' => $model->month
                ]);
            } else {
                $model->addError('user_id', 'User cannot be blank');
            }
        }
        $this->updateMenuItems();
        return $this->render('ctc', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Item model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $month = date('m', strtotime($date));
        $employee = Profile::findOne([
            'id' => $id
        ]);
        if (empty($employee)) {
            throw new NotFoundHttpException('No employee found.');
        }
        $model = new Item();
        $model->loadDefaultValues();
        $model->employee_id = $employee->id;
        $model->month = $date;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'head_id' => Head::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $heads = $post['Item']['heads'];
            foreach ($heads as $key => $head) {

                if ($head['type_id'] != null && $head['amount'] != null) {
                    $head = Head::findOne([
                        'id' => $key
                    ]);

                    if (empty($item)) {
                        $item = new Item();
                    }

                    $item->title = $head->title;
                    $item->month = $month;
                    $item->amount = $head['amount'];
                    $item->head_id = $key;
                    $item->type_id = $head['type_id'];
                    $item->state_id = Item::STATE_ACTIVE;
                    $item->employee_id = $employee->id;
                    $item->save();
                }
            }
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionAddExtraAmount()
    {
        $model = new Item();
        $model->loadDefaultValues();
        $model->state_id = Item::STATE_CURRENT;
        $this->updateMenuItems();

        $post = \Yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $employees = $post['Item']['employee_id'];

            foreach ($employees as $employee) {

                $head = $post['Item']['head_id'];

                $model = Item::findActive([
                    'state_id' => Item::STATE_CURRENT
                ])->andWhere([
                    'head_id' => $head,
                    'employee_id' => $employee
                ])->one();

                if (empty($model)) {
                    $model = new Item();
                }

                $model->title = $post['Item']['title'];
                $model->month = $post['Item']['month'];
                $model->head_id = $head;
                $model->state_id = Item::STATE_CURRENT;
                $model->amount = $post['Item']['amount'];
                $model->type_id = $post['Item']['type_id'];
                $model->employee_id = $employee;
                $model->save();
            }
            return $this->render('index', [
                'model' => $model
            ]);
        }

        return $this->render('add-extra', [
            'model' => $model
        ]);
    }
    
    public function actionSync($time)
    {
        $user_salaries = SalarySlip::getCurrentSalaries();
        
        if ($time == Item::IS_MONTHLY) {
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                foreach ($user_salaries as $user_salary) {
                    
                    Item::addBasic($user_salary, $time);
                }
                \Yii::$app->session->setFlash('success', 'Salary Added as Month');
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                \Yii::$app->session->setFlash('error', VarDumper::dumpAsString($e->getMessage()));
            }
            $this->redirect('sync');
        }
        if ($time == Item::IS_YEARLY) {
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                foreach ($user_salaries as $user_salary) {
                    Item::addBasic();
                }
                \Yii::$app->session->setFlash('success', 'Salary Added as Year');
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                \Yii::$app->session->setFlash('error', VarDumper::dumpAsString($e->getMessage()));
            }
            $this->redirect('sync');
        }
    }

    /**
     * Updates an existing Item model.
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
     * Clone an existing Item model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Item();
        $model->loadDefaultValues();
        $model->state_id = Item::STATE_ACTIVE;

        $model->id = $old->id;

        $model->title = $old->title;

        $model->month = $old->month;

        $model->amount = $old->amount;

        $model->head_id = $old->head_id;

        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id
        $model->state_id = $old->state_id;

        $model->employee_id = $old->employee_id;
        // $model->created_by_id = $old->created_by_id
        $model->created_by_id = $old->created_by_id;
        // $model->created_on = $old->created_on
        $model->created_on = $old->created_on;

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
     * Deletes an existing Item model.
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
     * Truncate an existing Item model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Item::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Item::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Item Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Item model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Item the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Item::findOne($id)) !== null) {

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
                            'ctc'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['add-extra-amount'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Add Extra Amount</span>',
                        'title' => Yii::t('app', 'Add Extra Amount'),
                        'url' => [
                            'add-extra-amount'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['month'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Sync as Month</span>',
                        'title' => Yii::t('app', 'Sync as Month'),
                        'url' => [
                            'sync',
                            'time' => Item::IS_MONTHLY
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['year'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Sync as Year</span>',
                        'title' => Yii::t('app', 'Sync as Year'),
                        'url' => [
                            'sync',
                            'time' => Item::IS_YEARLY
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
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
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
}
