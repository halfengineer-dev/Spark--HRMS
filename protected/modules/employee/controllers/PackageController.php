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
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\Package as PackageSearch;
use Yii;
use app\modules\employee\models\search\HealthCard as HealthCardSearch;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;
use app\modules\review\models\Goal;
use app\modules\employee\models\HealthCard;

/**
 * PackageController implements the CRUD actions for Package model.
 */
class PackageController extends TController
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
                            'index',
                            'add',
                            'view',
                            'update',
                            'export-pdf',
                            'ajax',
                            'view',
                            'clone',
                            'insurance-users',
                            'pending-packages'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'api'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '@',
                            '*'
                        ]
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'approval',
                            'new-package'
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
     * Lists all Package models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new PackageSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
            if (is_null($employee)) {
                throw new NotFoundHttpException('The requested employee does not exist.');
            }
            $searchModel->employee_id = $employee->id;
            $params['Package']['employee_id'] = $employee->id;
        }
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);
        if (\yii::$app->request->isAjax && $id != null) {

            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Package model.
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
     * Creates a new Package model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $goal_id = null, $amount = null)
    {
        $model = new Package();
        $model->loadDefaultValues();
        $model->state_id = Package::STATE_INACTIVE;
        $model->ctc = 0;
        $model->total = 0;
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
        }
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $model->employee_id = $employee->id;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);

        if ($goal_id) {
            $goal = Goal::findOne($goal_id);
            if ($goal) {
                $model = $goal->getUpdatedPackage(null, $amount);
            }
        }
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post) && $model->validate()) {
            // if package added by review-report than skip the calculations
            if (! $goal_id) {
                $model->calculateInHand();
            }
            if (! isset($post['update'])) {
                $model->save();
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionNewPackage($id, $type = false)
    {
        $model = Package::findOne($id);
        $in_hand_percent = 0;
        $ctc_percent = 0;
        $gross_percent = 0;
        if ($type) {
            $revised_package = $model->reviewPackage;
        } else {
            $revised_package = $model->newPackage;
        }
        $package = $model->employee->currentPackage;
        if ($revised_package && $package) {
            $in_hand_percent = round(($revised_package->in_hand - $package->in_hand) / $package->in_hand * 100);
            $ctc_percent = round(($revised_package->ctc - $package->ctc) / $package->ctc * 100);
            $gross_percent = round(($revised_package->gross - $package->gross) / $package->gross * 100);
        }
        return $this->render('new-package', [
            'package' => $package,
            'revised_package' => $revised_package,
            'in_hand_percent' => $in_hand_percent,
            'ctc_percent' => $ctc_percent,
            'gross_percent' => $gross_percent
        ]);
    }

    public function actionApproval($id, $approval)
    {
        if (is_numeric($id)) {
            $package = Package::findOne($id);

            if ($package == null || $package->state_id == Package::STATE_ACTIVE) {
                throw new NotFoundHttpException('You are not allowed to update session');
            }
        }
        if ($package) {
            $package->state_id = $approval;
            if ($package->save()) {
                if (Package::STATE_APPROVED == $approval) {
                    return $this->redirect($package->getUrl());
                }
                \Yii::$app->session->setFlash('success', 'Thank you for your Confirmation!');
            }
        }
        return $this->goHome();
    }

    public function actionPendingPackages()
    {
        $searchModel = new PackageSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'p.state_id' => Package::STATE_INACTIVE
        ])->orWhere([
            'p.state_id' => Package::STATE_APPROVED
        ]);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Updates an existing Package model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->state_id == Package::STATE_APPROVED && ! User::isAdmin()) {
            throw new NotFoundHttpException('You cannot update approved package');
        }
        if ($model->state_id == Package::STATE_ACTIVE && ! User::isAdmin()) {
            throw new NotFoundHttpException('You cannot update active package');
        }
        $model->gross = $model->basic + $model->hra + $model->others + $model->medical + $model->conveyance_allowance;
        $model->ctc = $model->gross + $model->employer_pf + $model->employer_esi + $model->gratuity + $model->meal_benefits;
        $model->total = $model->pf + $model->esi + $model->loyalty_bonus + $model->tds + $model->insurance + $model->pt;
        $model->in_hand = $model->gross - $model->total;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->gross = $model->basic + $model->hra + $model->others + $model->medical + $model->conveyance_allowance;
            $model->ctc = $model->gross + $model->employer_pf + $model->employer_esi + $model->gratuity + $model->meal_benefits;
            $model->total = $model->pf + $model->esi + $model->loyalty_bonus + $model->tds + $model->insurance + $model->pt;
            $model->in_hand = $model->gross - $model->total;
            $model->save();
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionExportPdf($id)
    {
        $model = Package::find()->where([
            'id' => $id
        ])->all();
        $mpdf = new TPdfWriter();
        $mpdf->WriteHTML($this->renderPartial('salary', [
            'models' => $model
        ]));
        $filename = 'Salary Sheet' . date('Y-m-d') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Package::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Deletes an existing Package model.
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
     * Clone an existing Package model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Package();
        $model->loadDefaultValues();
        $model->state_id = Package::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->ctc = $old->ctc;
        $model->basic = $old->basic;
        $model->in_hand = $old->in_hand;
        $model->hra = $old->hra;
        $model->others = $old->others;
        $model->conveyance_allowance = $old->conveyance_allowance;
        $model->medical = $old->medical;
        $model->gross = $old->gross;
        $model->pf = $old->pf;
        $model->esi = $old->esi;
        $model->employer_pf = $old->employer_pf;
        $model->employer_esi = $old->employer_esi;
        $model->loyalty_bonus = $old->loyalty_bonus;
        $model->tds = $old->tds;
        $model->insurance = $old->insurance;
        $model->pt = $old->pt;
        $model->gratuity = $old->gratuity;
        $model->designation_id = $old->designation_id;
        $model->effective_from_date = $old->effective_from_date;
        $model->lock_date = $old->lock_date;
        // $model->state_id = $old->state_id;
        // $model->next_review_date = $old->next_review_date;
        $model->type_id = $old->type_id;
        $model->employee_id = $old->employee_id;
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
     * Truncate an existing Package model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Package::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Package::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Package Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Package model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Package the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Package::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    /**
     * Lists all Packages of Users having Insurance value
     *
     * @return mixed
     */
    public function actionInsuranceUsers()
    {
        $searchModel = new HealthCardSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('employee.user as u')->andWhere([
            'not in',
            'u.state_id',
            [
                User::STATE_INACTIVE,
                User::STATE_DELETED
            ]
        ]);
        $this->updateMenuItems();
        return $this->render('insurance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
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

            case 'insurance-users':
                {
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

            default:
            case 'view':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::hasDepartment("HR")
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::isAdmin()
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasDepartment("HR")
                        ];
                        $this->menu['difference'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Difference',
                            'title' => Yii::t('app', 'Difference'),
                            'url' => Url::toRoute([
                                'new-package',
                                'id' => $model->id,
                                'type' => true
                            ]),
                            'visible' => User::hasDepartment("HR")
                        ];
                        $this->menu['bond/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Bond',
                            'title' => Yii::t('app', 'Add Bond'),
                            'url' => Url::toRoute([
                                'bond/add',
                                'id' => $model->employee_id
                            ]),
                            'visible' => ($model->state_id == Package::STATE_ACTIVE) && User::hasDepartment("HR")
                        ];
                        $this->menu['export-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span>Salary Sheet',
                            'title' => Yii::t('app', 'Salary Sheet'),
                            'url' => [
                                'export-pdf',
                                'id' => $model->id
                            ],
                            'visible' => $model->state_id == Package::STATE_ACTIVE && User::hasDepartment("HR")
                        ];

                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::isAdmin()
                        ];
                    }
                }
        }
    }

    /**
     * Provide gate machine status along with cafeteria mode
     *
     * @return string[]|boolean[]|NULL[]
     */
    public function actionApi($gross = 0)
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '400'
        ];
        if (! is_numeric($gross) || $gross == 0) {
            $response['error'] = ' Gross amount invalid :' . $gross;
            return $response;
        }

        $model = new Package();
        $model->loadDefaultValues();
        $model->state_id = Package::STATE_INACTIVE;
        $model->type_id = Package::TYPE_APPRAISAL;

        $model->gross = (int) $gross;

        $model->calculateSalary();
        $response['data'] = $model->asJson();

        $response['status'] = '200';

        return $response;
    }
}
