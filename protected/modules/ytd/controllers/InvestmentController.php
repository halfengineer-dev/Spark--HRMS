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
use app\modules\ytd\models\search\Investment as InvestmentSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;

/**
 * InvestmentController implements the CRUD actions for Investment model.
 */
class InvestmentController extends TController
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
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'ajax',
                            'my'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return (User::hasDepartment('HR') || User::hasDepartment('Finance')) && User::hasRankGreaterThan(5000);
                        }
                    ],
                    [
                        'actions' => [
                            'add',
                            'update',
                            'view',
                            'ajax',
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
     * Lists all Investment models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new InvestmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Investment models.
     *
     * @return mixed
     */
    public function actionMy()
    {
        $searchModel = new InvestmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'e.employee_id' => User::getCurrentUser()
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Investment model.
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
     * Creates a new Investment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null)
    {
        $model = new Investment();
        $model->loadDefaultValues();
        $model->state_id = Investment::STATE_ACTIVE;

        if ($id && is_numeric($id)) {
            $profile = Profile::findOne($id);
            if ($profile == null) {
                throw new NotFoundHttpException('The requested profile does not exist.');
            }
            $model->employee_id = $id;
        }
        if (in_array(date('m'), [
            '1',
            '2',
            '3'
        ])) {
            $model->year = date('Y', strtotime('-1 year')) . '-' . date('Y');
        } else {
            $model->year = date('Y') . '-' . date('Y', strtotime('+1 year'));
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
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
     * Updates an existing Investment model.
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
     * Clone an existing Investment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Investment();
        $model->loadDefaultValues();
        $model->state_id = Investment::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->scheme_type_id = $old->scheme_type_id;
        $model->total_house_rent = $old->total_house_rent;
        $model->landlord_name = $old->landlord_name;
        $model->landlord_pan = $old->landlord_pan;
        $model->lta_total = $old->lta_total;
        $model->housing_loan_interest = $old->housing_loan_interest;
        $model->lic = $old->lic;
        $model->pf = $old->pf;
        $model->ppf = $old->ppf;
        $model->vpf = $old->vpf;
        $model->nsc = $old->nsc;
        $model->ulip = $old->ulip;
        $model->elss = $old->elss;
        $model->tution_fees = $old->tution_fees;
        $model->housing_loan_repayment = $old->housing_loan_repayment;
        $model->stamp_duty = $old->stamp_duty;
        $model->infrastructure_bonds = $old->infrastructure_bonds;
        $model->bank_fixed_deposit = $old->bank_fixed_deposit;
        $model->post_office_deposit = $old->post_office_deposit;
        $model->senior_citizen_savings = $old->senior_citizen_savings;
        $model->sukanya_scheme = $old->sukanya_scheme;
        $model->others = $old->others;
        $model->pension_funds = $old->pension_funds;
        $model->central_gov_pension_scheme = $old->central_gov_pension_scheme;
        $model->national_pension_scheme = $old->national_pension_scheme;
        $model->medical_individual = $old->medical_individual;
        $model->medical_parents = $old->medical_parents;
        $model->health_check_up = $old->health_check_up;
        $model->interest_on_loan = $old->interest_on_loan;
        $model->deduction_on_deposits = $old->deduction_on_deposits;
        $model->other_deductions = $old->other_deductions;
        $model->previous_income = $old->previous_income;
        $model->previous_pf = $old->previous_pf;
        $model->previous_pt = $old->previous_pt;
        $model->previous_tds = $old->previous_tds;
        $model->income_from_other_source = $old->income_from_other_source;
        $model->employee_id = $old->employee_id;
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
     * Deletes an existing Investment model.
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
     * Truncate an existing Investment model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Investment::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Investment::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Investment Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Investment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Investment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Investment::findOne($id)) !== null) {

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
            case 'my':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add',
                            'id' => User::getCurrentUser()
                        ]
                        // 'visible' => User::isAdmin ()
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

                        $this->menu['tax/add'] = [
                            'label' => '<span class="fa fa-eye"></span> Tax',
                            'title' => Yii::t('app', 'Tax Distribution'),
                            'url' => Url::to([
                                'tax/add',
                                'id' => $model->id
                            ])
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
                            'url' => $model->getUrl('update')
                            // 'visible' => User::hasDepartment("HR") && User::hasRankGreaterThan(5000)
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
