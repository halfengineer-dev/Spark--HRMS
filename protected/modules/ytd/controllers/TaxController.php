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
namespace app\modules\ytd\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\employee\models\Profile;
use app\modules\ytd\models\Investment;
use app\modules\ytd\models\Tax;
use app\modules\ytd\models\search\Tax as TaxSearch;
use Yii;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\VarDumper;

/**
 * TaxController implements the CRUD actions for Tax model.
 */
class TaxController extends TController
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
                            'clone',
                            'ajax',
                            'mass',
                            'index'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'add',
                            'index',
                            'update',
                            'ajax',
                            'calculation',
                            'detail-view',
                            'sync'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasDepartment('HR') && User::hasRankGreaterThan(5000);
                        }
                    ],
                    [
                        'actions' => [
                            'view',
                            'my'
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
     * Lists all Tax models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TaxSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Tax models.
     *
     * @return mixed
     */
    public function actionMy()
    {
        $searchModel = new TaxSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'employee_id' => User::getCurrentUser()
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Tax model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $package = $model->employee->currentPackage;
        $asc_months = Tax::getLast12Months();
        $dataArray = [];
        $columns = [];
        foreach ($asc_months as $key) {
            // $columns['month'] = $key;
            $last_package = Tax::getPaidSalaries($model->employee_id);
            $salary_sheet = $model->getEmployeeSalaryPackage($key);
            $columns['gross'] = $salary_sheet ? Tax::getSalaryGross($salary_sheet->id) : ($last_package['last_salary_month'] < $key ? $package->gross : 0);
            $columns['in_hand'] = ($salary_sheet) ? $salary_sheet->in_hand : ($last_package['last_salary_month'] < $key ? $package->in_hand : 0);
            $columns['deductions'] = ($salary_sheet) ? ($salary_sheet->pt + $salary_sheet->insurance) : ($last_package['last_salary_month'] < $key ? ($package->pt + $package->insurance) : 0);
            $columns['tax'] = $model->getTaxValue($key);
            $columns['investment'] = ($model->investment) ? round($model->investment->getOtherDeductionsSum() / 12, 2) : 0;
            $columns['hra_paid'] = ($model->investment) ? round($model->investment->total_house_rent / 12, 2) : 0;
            $columns['class'] = ($salary_sheet) ? 'primary' : '';
            $dataArray[$key] = $columns;
        }
        $total['gross'] = array_sum(array_column($dataArray, 'gross'));
        $total['deduction'] = array_sum(array_column($dataArray, 'deductions'));
        $total['in_hand'] = array_sum(array_column($dataArray, 'in_hand'));
        $total['tax'] = array_sum(array_column($dataArray, 'tax'));
        $total['investment'] = round(array_sum(array_column($dataArray, 'investment')));
        $total['hra_paid'] = round(array_sum(array_column($dataArray, 'hra_paid')));
        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataArray
        ]);
        return $this->render('detail-view', [
            'items' => $dataProvider,
            'dataArray' => $dataArray,
            'months' => $asc_months,
            'model' => $model,
            'total' => $total
        ]);
    }

    /**
     * Displays a single Tax model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDetailView($id)
    {
        $model = $this->findModel($id);
        $deduction = $model->investment;
        $this->updateMenuItems($model);
        return $this->render('tax_view', [
            'model' => $model,
            'deduction' => $deduction
        ]);
    }

    /**
     * Creates a new Tax model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new Tax();
        $model->loadDefaultValues();
        $model->state_id = Tax::STATE_ACTIVE;

        /*
         * if (is_numeric($id)) {
         * $post = Post::findOne($id);
         * if ($post == null)
         * {
         * throw new NotFoundHttpException('The requested post does not exist.');
         * }
         * $model->id = $id;
         *
         * }
         */

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);
        if (in_array(date('m'), [
            '1',
            '2',
            '3'
        ])) {
            $model->year = date('Y', strtotime('-1 year')) . '-' . date('Y');
        } else {
            $model->year = date('Y') . '-' . date('Y', strtotime('+1 year'));
        }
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
     * Updates an existing Tax model.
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
     * Clone an existing Tax model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Tax();
        $model->loadDefaultValues();
        $model->state_id = Tax::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->employee_id = $old->employee_id;
        $model->taxable_amount = $old->taxable_amount;
        $model->total_tax = $old->total_tax;
        $model->year = $old->year;
        $model->apr = $old->apr;
        $model->may = $old->may;
        $model->jun = $old->jun;
        $model->jul = $old->jul;
        $model->aug = $old->aug;
        $model->sep = $old->sep;
        $model->oct = $old->oct;
        $model->nov = $old->nov;
        $model->dec = $old->dec;
        $model->jan = $old->jan;
        $model->feb = $old->feb;
        $model->mar = $old->mar;
        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id;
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
     * Deletes an existing Tax model.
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
     * Truncate an existing Tax model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Tax::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Tax::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Tax Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Renders a view file for all calculations description
     * @param integer $id
     * @return string
     */
    public function actionCalculation($id)
    {
        $model = $this->findModel($id);
        $package = $model->employee->currentPackage;
        $investment = Investment::findActive()->andWhere([
            'employee_id' => $model->employee_id
        ])->one();
        return $this->render('calculation', [
            'package' => $package,
            'investment' => $investment
        ]);
    }

    /**
     * Re-calculates the tax amount
     * @param integer $id
     * @return \yii\web\Response
     */
    public function actionSync($id)
    {
        $model = $this->findModel($id);
        Tax::calculateTax($model->employee->currentPackage->id);
        return $this->redirect($model->getUrl());
    }

    /**
     * Finds the Tax model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Tax the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Tax::findOne($id)) !== null) {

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
                        'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                    ];
                    if ($model != null) {
                        $this->menu['investment/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Deductions',
                            'title' => Yii::t('app', 'Add Deductions'),
                            'url' => Url::toRoute([
                                'investment/add',
                                'id' => $model->employee_id
                            ]),
                            'visible' => Tax::getAddVisibility()
                        ];
                        $this->menu['sync'] = [
                            'label' => '<span class="fas fa-refresh"></span> Sync Tax',
                            'title' => Yii::t('app', 'Sync Tax'),
                            'url' => $model->getUrl('sync'),
                            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['calculation'] = [
                            'label' => '<span class="fas fa-eye"></span> Calculations',
                            'title' => Yii::t('app', 'View Calculations'),
                            'url' => $model->getUrl('calculation'),
                            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasDepartment('HR') && User::hasRankGreaterThan(5000)
                        ];
                    }
                }
        }
    }
}
