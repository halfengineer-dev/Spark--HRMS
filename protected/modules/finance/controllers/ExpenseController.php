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
namespace app\modules\finance\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\File;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\finance\models\Currency;
use app\modules\finance\models\Expense;
use app\modules\finance\models\ExpenseType;
use app\modules\finance\models\Vendor;
use app\modules\finance\models\VendorForm;
use app\modules\finance\models\search\Expense as ExpenseSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;

/**
 * ExpenseController implements the CRUD actions for Expense model.
 */
class ExpenseController extends TController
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
                        'groups' => [
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'ajax',
                            'clone',
                            'transaction',
                            'vendor',
                            'get-bill-file',
                            'get-bill'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Finance',
                            'Directors'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Expense models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Expense model.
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
     * Create Transcation
     *
     * @param integer $id
     * @return mixed
     */
    public function actionTransaction($id, $vendor_id)
    {
        $expense = $this->findModel($id);
        $model = new VendorForm();
        if (! is_numeric($vendor_id)) {
            throw new NotFoundHttpException('The requested vendor does not exist.');
        }
        if (is_numeric($vendor_id)) {
            $vendor = Vendor::findOne($vendor_id);
            if ($vendor == null) {
                throw new NotFoundHttpException('The requested vendor does not exist.');
            }
            $model->id = $vendor_id;
        }
        $model->name = $vendor->full_name;
        $model->bank_ifsc = $vendor->bank_ifsc;
        $model->bank_account = $vendor->bank_account;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->validate()) {
            if ($expense->createTranscation($model, preg_replace('/[^a-zA-Z0-9]/', '', $expense->title))) {
                return $this->redirect($expense->getUrl());
            }
        }

        $this->updateMenuItems();
        return $this->render('transaction', [
            'formModel' => $model,
            'model' => $expense
        ]);
    }

    public function actionVendor($id, $q = null)
    {
        $query = Vendor::findActive();
        $query->andFilterWhere([
            'like',
            'full_name',
            $q
        ]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('expense', [
            'dataProvider' => $dataProvider,
            'q' => $q,
            'id' => $id
        ]);
    }

    /**
     * Creates a new Expense model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id=null)
    {
        $model = new Expense();
        $model->loadDefaultValues();
        $model->state_id = Expense::STATE_UNPAID;
        $model->check_id = Expense::PAYMENT_CASH;

        $model->currency_id = 5;

          if (is_numeric($id)) {
          $post = Vendor::findOne($id);
          if ($post == null)
          {
          throw new NotFoundHttpException('The requested Vendor does not exist.');
          }
          $model->vendor_id = $id;
         
          }
         
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'type_id' => ExpenseType::class,
            'company_id' => Company::class,
            'currency_id' => Currency::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $image = UploadedFile::getInstance($model, 'bill_file');
            $checkFile = UploadedFile::getInstance($model, 'check_file');

            if ($model->save()) {
                if ($image != null) {
                    $attachment = File::add($model, $image);
                    $model->bill_file = $attachment->id;

                    $model->updateAttributes([
                        'bill_file'
                    ]);
                }
                if ($checkFile != null) {
                    $checkFileAttachment = File::add($model, $checkFile);
                    $model->check_file = $checkFileAttachment->id;
                    $model->updateAttributes([
                        'check_file'
                    ]);
                }
            }
            return $this->redirect($model->getUrl());
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Expense model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $old_image = $model->bill_file;
        $oldCheckFile = $model->check_file;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $image = UploadedFile::getInstance($model, 'bill_file');
            $checkFile = UploadedFile::getInstance($model, 'check_file');

            if ($image != null) {
                $attachment = File::add($model, $image);
                $model->bill_file = $attachment->id;
            } else {
                $model->bill_file = $old_image;
            }
            if ($checkFile != null) {
                $checkFileAttachment = File::add($model, $checkFile);
                $model->check_file = $checkFileAttachment->id;
            } else {
                $model->check_file = $oldCheckFile;
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
        }

        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Expense model.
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Expense::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Expense();
        $model->loadDefaultValues();
        $model->state_id = Expense::STATE_UNPAID;

        $model->title = $old->title;

        $model->currency_id = $old->currency_id;

        $model->amount = $old->amount;

        $model->day = $old->day;

        $model->due_date = $old->due_date;

        $model->check_id = $old->check_id;

        $model->bill_file = $old->bill_file;

        $model->check_file = $old->check_file;

        $model->check_no = $old->check_no;

        $model->type_id = $old->type_id;

        $model->description = $old->description;

        $model->company_id = $old->company_id;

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
     * Truncate an existing Expense model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Expense::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Expense::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Expense Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionGetBill($id)
    {
        return $this->redirect([
            'get-bill-file',
            'id' => $id
        ]);
    }

    public function actionGetBillFile($id)
    {
        $expense = $this->findModel($id);
        $file = File::findByKey($expense->bill_file);
        return \Yii::$app->response->sendFile($file->getFullPath());
    }

    /**
     * Finds the Expense model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Expense the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Expense::findOne($id)) !== null) {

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
                        $this->menu['transaction'] = array(
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Transaction',
                            'title' => Yii::t('app', 'Transaction'),
                            'url' => $model->getUrl('vendor')
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['cheque/add'] = array(
                            'label' => '<span class="glyphicon glyphicon-plus">Cheque</span>',
                            'title' => Yii::t('app', 'Cheque'),
                            'url' => [
                                'cheque/add',
                                'id' => $model->id
                            ]
                        );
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
