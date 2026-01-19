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
namespace app\modules\helpdesk\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;
use app\modules\helpdesk\models\search\Ticket as TicketSearch;
use app\modules\helpdesk\models\search\TicketType;
use Yii;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\comment\models\Comment;

/**
 * TicketController implements the CRUD actions for Ticket model.
 */
class TicketController extends TController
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
                            'mass',
                            'index',
                            'fix-ticket',
                            'reassign'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'all-tickets'
                        ],
                        'allow' => true,
                        'groups' => [
                            'IT'
                        ]
                    ],
                    [
                        'actions' => [
                            'my',
                            'add',
                            'view',
                            'clone',
                            'ajax',
                            'reassign',
                            'search',
                            'select',
                            'conclusion',
                            'update',
                            'pending',
                            'convert',
                            'assign-me',
                            'pending-me',
                            'pending-other',
                            'add-feedback',
                            'escalate',
                            'transfer',
                            'reassign'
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
     * Lists my Ticket models.
     *
     * @return mixed
     */
    public function actionMy()
    {
        $searchModel = new TicketSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'r.created_by_id' => Yii::$app->user->id
        ]);
        /*
         * $dataProvider->query->andWhere([
         * '!=',
         * 'r.state_id',
         * Ticket::STATE_FIXED
         * ]);
         */

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionPending()
    {
        $searchModel = new TicketSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'r.assign_to_id' => Yii::$app->user->id
        ]);
        $dataProvider->query->andWhere([
            'not in',
            'r.state_id',
            [
                Ticket::STATE_FIXED
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionAllTickets()
    {
        $searchModel = new TicketSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'helpdesk_id' => 6
        ]);

        $dataProvider->query->andWhere([
            'not in',
            'r.state_id',
            [
                Ticket::STATE_FIXED
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('all-tickets', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Ticket models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TicketSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Send email
     *
     * @param integer $id
     * @return string
     */
    public function actionEscalate($id)
    {
        $model = $this->findModel($id);

        $model->priority_id = 3;
        $model->mailSendToDirectors();
        Yii::$app->session->setFlash('success', 'Email has been sent successfully.');
        return $this->redirect($model->getUrl());
    }

    public function actionReassign($id, $assign_to_id = null)
    {
        $model = $this->findModel($id);

        if (! $model->isCommented()) {
            Yii::$app->session->setFlash('error', 'First assignee must add a comment.');
            return $this->redirect($model->getUrl());
        }
        if (! $model->isReassignAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }
        $sub_dept_ids = $model->getSubdeparments();
        if ($assign_to_id) {
            $model->assign_to_id = $assign_to_id;
            $model->pending_on_id = $assign_to_id;
            $model->state_id = Ticket::STATE_ASSIGNED;

            if ($model->save()) {

                return $this->redirect($model->getUrl());
            }
        }
        $model->assign_to_id = $model->assign_to_id;
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'type_id' => $model->helpdesk->type->id,
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1
            ]
        ]);
        $dataProvider->query->orWhere([
            'and',
            [
                'in',
                'type_id',
                $sub_dept_ids
            ],
            [
                'u.state_id' => User::STATE_ACTIVE
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('reassign', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionPendingOther($id, $pending_on_id = null)
    {
        $model = $this->findModel($id);

        $sub_dept_ids = $model->getSubdeparments();
        if ($pending_on_id) {
            $model->pending_on_id = $pending_on_id;

            if ($model->save()) {
                return $this->redirect($model->getUrl());
            } else {
                $errors = $model->getFirstErrors();
                Yii::$app->session->setFlash('error', implode('<br>', $errors));
            }
        }
        $model->pending_on_id = $model->pending_on_id;
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'type_id' => $model->helpdesk->type->id,
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1
            ]
        ]);
        $dataProvider->query->orWhere([
            'and',
            [
                'in',
                'type_id',
                $sub_dept_ids
            ],
            [
                'u.state_id' => User::STATE_ACTIVE
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('pending-by', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Ticket model.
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
        $content = 'Ticket Access : User id : {user_id} IP : {ip}';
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
     * Closes All Under Review Tickets
     *
     *
     * @return mixed
     */
    public function actionFixTicket()
    {
        $tickets = Ticket::find()->where([
            'state_id' => Ticket::STATE_UNDERREVIEW
        ]);

        foreach ($tickets->each() as $ticket) {
            $ticket->state_id = Ticket::STATE_FIXED;
            $ticket->updateAttributes([
                'state_id'
            ]);
        }

        return $this->redirect([
            'index'
        ]);
    }

    public function actionSelect($id = null)
    {
        $model = null;
        if (is_numeric($id)) {
            $model = $this->findModel($id);
        }

        $items = [];
        $data = [];
        $records = Type::findActive()->all();
        if (! empty($records)) {
            foreach ($records as $record) {

                if ($model) {
                    $data['url'] = Url::toRoute([
                        'ticket/transfer',
                        'id' => $model->id,
                        'type' => $record->id
                    ]);
                } else {
                    $data['url'] = Url::toRoute([
                        'ticket/add',
                        'id' => $record->id
                    ]);
                }
                $data['title'] = $record->title;
                $data['description'] = $record->description;
                $items[] = $data;
            }
        }

        $this->updateMenuItems();
        return $this->render('select', [
            'items' => $items
        ]);
    }

    /**
     * Creates a new Ticket model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Ticket();
        $model->loadDefaultValues();
        $model->state_id = Ticket::STATE_NEW;
        // $model->estimated_time = 0;
        // $model->actual_time = 0;
        $model->planned_start_date = date('Y-m-d H:i:s');
        $model->planned_end_date = date('Y-m-d H:i:s', strtotime("+1 day"));
        if (is_numeric($id)) {
            $ticket = Type::findOne($id);
        }
        if (! isset($ticket)) {
            throw new NotFoundHttpException('The requested type does not exist.');
        }
        $model->helpdesk_id = $id;

        $model->checkRelatedData([
            'assign_to_id' => User::class,
            'created_by_id' => User::class,
            'helpdesk_id' => Type::class,
            'type_id' => TicketType::class
        ]);

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->estimated_time = 1800;
            if (isset($post['Ticket']['estimated_time'])) {
                $model->estimated_time = strtotime($post['Ticket']['estimated_time']) - strtotime('TODAY');
            }
            $model->description .= 'IP : ' . Yii::$app->request->userIP . PHP_EOL;
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionSearch()
    {
        $request = Yii::$app->request;

        $get = $request->get();

        $query = Ticket::find()->where([
            '!=',
            'state_id',
            Ticket::STATE_FIXED
        ]);
        $query->andFilterWhere([
            'like',
            'title',
            $get
        ])->all();

        return $query->title;
    }

    /**
     * Updates an existing Ticket model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->state_id >= Ticket::STATE_INPROGRESS) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }

        $model->estimated_time = $model->getEstimatedTime();

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->estimated_time = 1800;
            if (isset($post['Ticket']['estimated_time'])) {
                $model->estimated_time = strtotime($post['Ticket']['estimated_time']) - strtotime('TODAY');
            }
            if ($model->save()) {
                return $this->goBack($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Ticket model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionAddFeedback($id)
    {
        $model = $this->findModel($id);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->rating = $post['Ticket']['rating'];
            $model->updateAttributes([
                'rating'
            ]);
            $model->updateFeeds($model->rating . ' Rating Updated');
            return $this->redirect($model->getUrl());
        }
    }

    /**
     * Clone an existing Ticket model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Ticket();
        $model->loadDefaultValues();

        $model->title = $old->title;

        $model->description = $old->description;

        $model->helpdesk_id = $old->helpdesk_id;

        $model->type_id = $old->type_id;

        // conclusion and end date must not be cloned
        // $model->conclusion = $old->conclusion;

        $model->priority_id = $old->priority_id;

        $model->start_date = $old->start_date;

        // $model->end_date = $old->end_date;

        $model->estimated_time = $old->estimated_time;

        $model->actual_time = $old->actual_time;

        $model->assign_to_id = $old->assign_to_id;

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
     * Deletes an existing Ticket model.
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
     * Truncate an existing Ticket model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Ticket::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Ticket::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Ticket Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Ticket::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);
        $model->scenario = "conclusion";
        $model->loadDefaultValues();
        $model->actual_time = gmdate('H:i', $model->actual_time);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Ticket::STATE_UNDERREVIEW;
            $model->actual_time = strtotime($post['Ticket']['actual_time']) - strtotime("TODAY");
            if ($model->save()) {
                $model->updateHistory('Marked in-Review');
                return $this->redirect($model->getUrl());
            }
        }

        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    public function actionTransfer($id, $type)
    {
        $model = $this->findModel($id);
        $model->helpdesk_id = $type;
        $model->assign_to_id = $model->getManagerId();
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Ticket transfer successfully.');
        }
        return $this->goBack($model->getUrl());
    }

    /**
     * Finds the Ticket model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Ticket the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Ticket::findOne($id)) !== null) {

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
            case 'my':
            case 'pending':
            case 'index':
                {
                    $this->menu['select'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'select'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['fix-ticket'] = [
                        'label' => 'Close All',
                        'title' => Yii::t('app', 'Close Under-review'),
                        'url' => [
                            'fix-ticket'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to Close All Under-review Tickets??"
                        ],
                        'visible' => User::isAdmin()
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
            case 'select':
                {
                    $this->menu['type/add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'type/add'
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
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {

                        $this->menu['clone'] = [
                            'label' => '<i class="fa fa-clone"></i>',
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
                        $this->menu['pms/task/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Add to Task',
                            'title' => Yii::t('app', 'Add to Task'),
                            'url' => Url::toRoute([
                                '/pms/task/add',
                                'id' => null,
                                'ticket_id' => $model->id
                            ]),
                            'visible' => User::hasRankGreaterThan('1000')
                        ];
                        $this->menu['pending-on-me'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> PendingByMe',
                            'title' => Yii::t('app', 'Pending by me'),
                            'url' => $model->getUrl('pending-me'),
                            'visible' => $model->isReassignAllowed()
                        ];

                        $this->menu['pending-on-other'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> PendingByOther',
                            'title' => Yii::t('app', 'Pending by Other'),
                            'url' => $model->getUrl('pending-other'),
                            'visible' => $model->isReassignAllowed()
                        ];

                        $this->menu['assign-me'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> AssignMe',
                            'title' => Yii::t('app', 'Assign to me'),
                            'url' => $model->getUrl('assign-me'),
                            'visible' => $model->isReassignAllowed()
                        ];
                        $this->menu['reassign'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> AssignOthers',
                            'title' => Yii::t('app', 'Reassign'),
                            'url' => $model->getUrl('reassign'),
                            'visible' => $model->isReassignAllowed()
                        ];
                        $this->menu['escalate'] = [
                            'label' => '<span class="glyphicon glyphicon-exclamation-sign"></span> Escalate',
                            'title' => Yii::t('app', 'Escalate'),
                            'url' => $model->getUrl('escalate')
                        ];
                        $this->menu['transfer'] = [
                            'label' => '<span class="glyphicon glyphicon-user">Transfer</span>',
                            'title' => Yii::t('app', 'transfer ticket'),
                            'url' => $model->getUrl('select')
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

    public function actionAssignMe($id)
    {
        $model = $this->findModel($id);
        $sub_dept_ids = $model->getSubdeparments();
        if (User::isAdmin() || in_array(Yii::$app->user->identity->type_id, $sub_dept_ids)) {

            $model->assign_to_id = Yii::$app->user->id;
            if ($model->save()) {
                \Yii::$app->session->setFlash('success', 'Ticket assign successfully!!!');
            } else {
                \Yii::$app->session->setFlash('error', 'Error while assigning ticket to yourself!!!');
            }
        }

        return $this->redirect($model->getUrl());
    }

    public function actionPendingMe($id)
    {
        $model = $this->findModel($id);
        $sub_dept_ids = $model->getSubdeparments();
        if (User::isAdmin() || in_array(Yii::$app->user->identity->type_id, $sub_dept_ids)) {

            $model->pending_on_id = Yii::$app->user->id;
            if ($model->save()) {
                \Yii::$app->session->setFlash('success', 'Pending status updated successfully!!!');
            } else {
                \Yii::$app->session->setFlash('error', 'Error while assigning ticket to yourself!!!');
            }
        }

        return $this->redirect($model->getUrl());
    }
}
