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
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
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
                            'pending-packages',
                            'package'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors',
                            'Finance'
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
        $user_id = \Yii::$app->user->id;
        $ip = \Yii::$app->request->getUserIP();
        $content = 'Package Access : User id : {user_id} IP : {ip}';
        $msg = str_replace([
            '{user_id}',
            '{ip}'
        ], [
            $user_id,
            $ip
        ], $content);

        $model->updateFeeds($msg);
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
    public function actionAdd($id, $goal_id = null, $amount = null, $gross = null, $stipend = false, $night_shift_allowance = false, $pf = false)
    {
        if ($gross == null) {
            return $this->redirect([
                'package',
                'id' => $id
            ]);
        }

        $model = new Package();
        $model->loadDefaultValues();
        $model->state_id = Package::STATE_INACTIVE;
        $model->ctc = 0;
        $model->total = 0;
        $model->gross = $gross;
        $model->stipend = $stipend;

        if ($night_shift_allowance) {
            $model->ctc = 2000;
            $model->gross = $gross + 2000;
        }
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

        $model->effective_from_date = date('Y-m-d H:i:s');
        $model->next_review_date = Goal::updateEndDate($model->effective_from_date);
        $model->lock_date = $model->next_review_date;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);

        if ($goal_id) {
            $goal = Goal::findOne($goal_id);
            if ($goal == null) {
                throw new NotFoundHttpException('The requested goal does not exist.');
            }
            $model = $goal->getUpdatedPackage(null, $amount);
        }
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if (! $goal_id) {
            $model->calculateSalary($pf);
        }
        if ($model->load($post) && $model->validate()) {

            // if package added by review-report than skip the calculations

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
        $revised_package = $this->findModel($id);

        $package = $revised_package->employee->currentPackage;

        if ($package == null || $package->id == $revised_package->id) {
            $package = $revised_package->getOldPackage();
        }

        return $this->render('new-package', [
            'package' => $package,
            'revised_package' => $revised_package
        ]);
    }

    public function actionApproval($id, $approval)
    {
        $package = $this->findModel($id);

        if ($package->state_id != Package::STATE_APPROVED) {
            throw new NotFoundHttpException('You are not allowed to update session');
        }

        $package->state_id = $approval;
        if ($package->save()) {

            \Yii::$app->session->setFlash('success', 'Thank you for your Confirmation!');
        }

        return $this->redirect($package->getUrl());
    }

    public function actionPendingPackages()
    {
        $searchModel = new PackageSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            'p.state_id',
            [
                Package::STATE_INACTIVE,
                Package::STATE_APPROVED,
                Package::STATE_REJECTED
            ]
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
    public function actionUpdate($id, $gross = null, $recalculate = false)
    {
        $model = $this->findModel($id);
        if ($model->state_id == Package::STATE_APPROVED && ! User::hasAccess(10000, 'HR')) {
            throw new NotFoundHttpException('You cannot update approved package');
        }
        if ($model->state_id == Package::STATE_ACTIVE && ! User::hasAccess(10000, 'HR')) {
            throw new NotFoundHttpException('You cannot update active package');
        }

        if ($gross) {
            $model->gross = $gross;
            $recalculate = true;
        }
        if ($recalculate) {
            $model->calculateSalary();
        }

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $gross_old = $model->gross;
        if ($model->load($post)) {

            if ($gross_old != $model->gross) {
                $recalculate = true;
            }
            if ($recalculate) {
                $model->calculateSalary();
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

    public function actionPackage($id)
    {
        $model = new Package();
        $profile = Profile::findOne($id);
        if (is_null($profile)) {
            throw new NotFoundHttpException('The requested employee does not exist. =' . $id);
        }
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {

            return $this->redirect([
                'add',
                'id' => $profile->id,
                'gross' => $model->gross,
                'stipend' => $model->stipend,
                'pf' => $model->pf,
                'night_shift_allowance' => $model->night_shift_allowance
            ]);
        }
        $this->updateMenuItems();
        return $this->render('package', [
            'model' => $model
        ]);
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
        $model->effective_from_date = Goal::updateStartDate($old->effective_from_date ?? date('Y-m-d'));
        $model->next_review_date = Goal::updateEndDate($old->next_review_date);

        $model->gross = $old->gross;

        $model->designation_id = $old->designation_id;

        $model->lock_date = $old->lock_date;

        $model->type_id = $old->type_id;
        $model->employee_id = $old->employee_id;
        $model->calculateSalary();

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
                            'label' => '<i class="fa fa-clone"></i> Clone',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasDepartment("HR")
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
    public function actionApi($gross = 0, $stipend = false, $pf = false, $night_shift_allowance = false)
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

        if ($night_shift_allowance) {
            $model->ctc = 2000;
            $model->gross = $model->gross + 2000;
        }
        $model->stipend = $stipend;

        $model->calculateSalary($pf);
        $response['data'] = $model->asJson();

        $response['status'] = '200';

        return $response;
    }
}
