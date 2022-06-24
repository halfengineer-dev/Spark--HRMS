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
namespace app\modules\employee\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\employee\models\Award;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\Award as AwardSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\employee\models\CertificateForm;
use app\components\TPdfWriter;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use app\modules\company\models\Company;
use app\modules\employee\models\AwardNominee;

/**
 * AwardController implements the CRUD actions for Award model.
 */
class AwardController extends TController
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
                            'ajax',
                            'view',
                            'print',
                            'print-pdf'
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
     * Lists all Award models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new AwardSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
            if (is_null($employee)) {
                throw new NotFoundHttpException('The requested employee does not exist.');
            }
            $searchModel->employee_id = $employee->id;
            $params['Award']['employee_id'] = $employee->id;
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
     * Displays a single Award model.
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
     * Creates a new Award model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null, $n = null)
    {
        $model = new Award();
        $model->loadDefaultValues();
        $model->state_id = Award::STATE_INACTIVE;

        if (is_numeric($n)) {
            $nominee = AwardNominee::findOne($n);
            if ($nominee) {
                $employee = $nominee->employee;
                $model->type_id = $nominee->award_type_id;
                $model->employee_id = $nominee->employee_id;
                $model->period_id = $nominee->event->type_id;
                $model->title = $nominee->awardType->title;
                $model->content = $nominee->remark;
                $model->event_id = $nominee->event_id;
            }
        } else {
            if (is_numeric($id)) {
                $employee = Profile::findOne($id);
            }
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
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Award model.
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
     * Deletes an existing Award model.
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
     * Truncate an existing Award model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Award::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Award::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Award Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Prints the certificate pdf for the award
     *
     * @param integer $id
     * @return array|array[]|string
     */
    public function actionPrint($id)
    {
        $model = $this->findModel($id);
        $form = new CertificateForm();
        $form->employee = $model->employee->full_name;
        $form->type = $model->type;
        $post = \yii::$app->request->post();
        $employee = Profile::findOne($model->employee_id);
        $company = Company::findOne([
            'id' => $employee->company_id
        ]);
        if (\yii::$app->request->isAjax && $form->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($form);
        }
        if ($form->load($post)) {
            $msg = $form->getCertificateMsg();

            $html = $this->renderPartial('exportpdf', [
                'form' => $form,
                'msg' => $msg
            ]);
            $title = "Certificate-" . $form->employee;
            $defaultConfig = (new ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];
            $defaultFontConfig = (new FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'];
            $mpdf = new TPdfWriter([
                'mode' => 'utf-8',
                'format' => 'A4-P',
                'margin_left' => 5,
                'margin_right' => 5,
                'margin_top' => 5,
                'margin_bottom' => 5,
                'margin_header' => 0,
                'margin_footer' => 0,
                'fontDir' => array_merge($fontDirs, [
                    PROTECTED_PATH . '/modules/employee/views/fonts'
                ]),
                'fontdata' => $fontData + [
                    'notoserifitalic' => [
                        'R' => 'NotoSerif-Italic.ttf',
                        'I' => 'NotoSerif-Italic.ttf'
                    ],
                    'z003' => [
                        'R' => 'Z003-MediumItalic.ttf',
                        'I' => 'Z003-MediumItalic.ttf'
                    ]
                ],
                'default_font' => 'notoserifitalic'
            ]);
            $mpdf->AddPage('L');
            $mpdf->enableWaterMark($company->title);
            $mpdf->watermarkTextAlpha = 0.02;
            $mpdf->WriteHTML($html);
            $mpdf->Output($title . '.pdf', 'D');
            exit();
        }
        $this->updateMenuItems($model);
        return $this->render('certificate-form', [
            'model' => $model,
            'form_model' => $form
        ]);
    }

    /**
     * Prints the certificate pdf for the award
     *
     * @param integer $id
     * @return array|array[]|string
     */
    public function actionPrintPdf($id)
    {
        $model = $this->findModel($id);
        $employee = Profile::findOne($model->employee_id);
        $company = Company::findOne([
            'id' => $employee->company_id
        ]);
        $msg = $model->getCertificateMsg();

        $html = $this->renderPartial('exportpdf', [
            'model' => $model,
            'msg' => $msg
        ]);
        $title = "Certificate-" . $model->employee;
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $mpdf = new TPdfWriter([
            'mode' => 'utf-8',
            'format' => 'A4-P',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 5,
            'margin_bottom' => 5,
            'margin_header' => 0,
            'margin_footer' => 0,
            'fontDir' => array_merge($fontDirs, [
                PROTECTED_PATH . '/modules/employee/views/fonts'
            ]),
            'fontdata' => $fontData + [
                'notoserifitalic' => [
                    'R' => 'NotoSerif-Italic.ttf',
                    'I' => 'NotoSerif-Italic.ttf'
                ],
                'z003' => [
                    'R' => 'Z003-MediumItalic.ttf',
                    'I' => 'Z003-MediumItalic.ttf'
                ]
            ],
            'default_font' => 'notoserifitalic'
        ]);
        $mpdf->AddPage('L');
        $mpdf->enableWaterMark($company->title);
        $mpdf->watermarkTextAlpha = 0.02;
        $mpdf->WriteHTML($html);
        $mpdf->Output($title . '.pdf', 'D');
        exit();
    }

    /**
     * Finds the Award model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Award the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Award::findOne($id)) !== null) {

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
                        $this->menu['print'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span>',
                            'title' => Yii::t('app', 'Manual Print'),
                            'url' => $model->getUrl('print')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['print-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span>PDF',
                            'title' => Yii::t('app', 'Print Certificate'),
                            'url' => $model->getUrl('print-pdf')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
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
}
