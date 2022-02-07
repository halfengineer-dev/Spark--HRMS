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
use app\models\File;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\employee\models\Designation;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\Profile as ProfileSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * ProfileController implements the CRUD actions for Profile model.
 */
class ProfileController extends TController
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
                            'user-confirmation',
                            'probation-pending',
                            'ajax'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Profile models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProfileSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Profile model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id = null)

    {
        if ($id == null) {
            $id = Yii::$app->user->id;
        }
        try {
            $model = $this->findModel($id);
        } catch (HttpException $e) {
            if ($e->statusCode == '404') {
                return $this->redirect([
                    'add',
                    'id' => $id
                ]);
            }
        }
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    public function actionExportPdf($id)
    {
        $model = Profile::find()->where([
            'id' => $id
        ])->all();

        $html = $this->renderPartial('export', [
            'models' => $model
        ]);

        $title = "Responsibility Letter";
        $mpdf = new TPdfWriter([
            'mode' => 'utf-8',
            'format' => 'A4-P',
            'margin_left' => 20,
            'margin_right' => 20,
            'margin_top' => 25,
            'margin_bottom' => 25,
            'margin_header' => 0,
            'margin_footer' => 0
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output($title . '.pdf', 'I');
        exit();
    }

    public function actionUserConfirmation()
    {
        $searchModel = new ProfileSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('user as u')
            ->where([
            '=',
            'DATE(joining_date)',
            date('Y-m-d', strtotime("-3 months"))
        ])
            ->andWhere([
            'in',
            'u.state_id',
            [
                User::STATE_ACTIVE
            ]
        ]);
        $this->updateMenuItems();
        return $this->render('user-confirmation', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionProbationPending()
    {
        $searchModel = new ProfileSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->where([
                '>',
                'DATE(probation_till)',
                date('Y-m-d')
        ]);
        $this->updateMenuItems();
        return $this->render('probation-pending', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new Profile model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $profile_id = null)
    {
        $model = new Profile();
        $model->loadDefaultValues();
        $model->state_id = Profile::STATE_ACTIVE;

        if (is_numeric($id)) {
            $employee = User::findOne($id);
        }
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $employees = Profile::findOne([
            $model->resume_id = $employee->id
        ]);
        if (isset($employees)) {
            Yii::$app->getSession()->setFlash('danger', 'The employee profile already exist.');
            return $this->redirect(Yii::$app->request->referrer);
        }

        $model->full_name = $employee->full_name;
        $model->private_email = $employee->email;
        $model->resume_id = $employee->id;

        // Fetches profile record form jitalent
        if ($profile_id) {
            $profile = User::getProfileData($profile_id);
            if (isset($profile['candidate'])) {
                unset($profile['candidate']['id']);
                unset($profile['candidate']['created_by_id']);
                $model->setAttributes($profile['candidate']);
                $model->matrial_type_id = $profile['candidate']['marital_type_id'];
            }
        }
        $model->checkRelatedData([
            'company_id' => Company::class,
            'created_by_id' => User::class,
            'designation_id' => Designation::class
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
     * Updates an existing Profile model.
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
        $old_image = $model->profile_image;
        if ($model->load($post)) {
            $model->profile_image = $old_image;
            $uploaded_file = UploadedFile::getInstance($model, 'profile_image');
            if ($uploaded_file != null) {
                $file = File::add($model, $uploaded_file);
                $model->profile_image = $file->id;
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Profile::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Deletes an existing Profile model.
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
     * Truncate an existing Profile model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Profile::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Profile::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Profile Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Profile model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Profile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Profile::findOne($id)) !== null) {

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
                    /*
                     * $this->menu['add'] = [
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t('app', 'Add'),
                     * 'url' => [
                     * 'add'
                     * ]
                     * // 'visible' => User::isAdmin ()
                     * ];
                     */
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
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );

                        $this->menu['identity/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Add Entities',
                            'title' => Yii::t('app', 'add'),

                            'url' => [
                                'identity/add',
                                'id' => $model->id
                            ]
                        ];
                        $this->menu['profile/update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),

                            'url' => [
                                'profile/update',
                                'id' => $model->id
                            ]

                            // 'visible' => User::isAdmin ()
                        ];

                        $this->menu['export-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> Responsibility Letter',
                            'title' => Yii::t('app', 'Responsibility Letter'),
                            'url' => [
                                'export-pdf',
                                'id' => $model->id
                            ]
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
