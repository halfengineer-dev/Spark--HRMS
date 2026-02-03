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

use app\base\RandomColor;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use Yii;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;

/**
 * AccessCardController implements the CRUD actions for AccessCard model.
 */
class CalendarController extends TController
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
                            'index',
                            'birthday',
                            'appraisal',
                            'relieve'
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
     * Lists all birtday Calendar models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $events = [

            [
                'label' => 'Birthday',
                'url' => Url::toRoute([
                    '/employee/calendar/birthday'
                ])
            ],
            [
                'label' => 'Final Clear and Exits',
                'url' => Url::toRoute([
                    '/employee/calendar/relieve'
                ])
            ],
            [
                'label' => 'Review/Appraisal',
                'url' => Url::toRoute([
                    '/employee/calendar/appraisal'
                ])
            ]
        ];
        return $this->render('index', [
            'items' => $events
        ]);
    }

    /**
     * Lists all birtday Calendar models.
     *
     * @return mixed
     */
    public function actionBirthday($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $birthdays = Profile::findActive()->andWhere([
            'exit_date' => null
        ]);
        $events = [];
        $cur_year = date('Y');
        foreach ($birthdays->each() as $model) {
            $department = isset($model->user) ? $model->user->department : '';
            $event = new Event();
            $event->id = $model->id;
            $event->title = $model->full_name . '[' . $department . ']';
            $event->url = $model->url;
            $event->start = date($cur_year . '-m-d', strtotime($model->date_of_birth));
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }
        $this->updateMenuItems($y);
        return $this->render('_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    /**
     * Lists all Relieve Calendar models.
     *
     * @return mixed
     */
    public function actionRelieve($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $relieves = Relieve::find()->where([
            '>=',
            'last_working_date',
            $y . '-01'
        ])->andWhere([
            'not in',
            'state_id',
            [
                Relieve::STATE_CANCELLED
            ]
        ]);

        $clearance = Relieve::find()->where([
            '>=',
            'settlement_date',
            $y . '-01'
        ]);
        $events = [];
        foreach ($relieves->each() as $model) {
            $department = isset($model->employee) ? $model->employee->user->department : '';
            $event = new Event();
            $event->id = $model->id;
            $event->title = "Relieve  of " . $model->employee->full_name . '[' . $department . ']';
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->last_working_date));
            $event->backgroundColor = '#6b8e23';
            $events[] = $event;
        }

        foreach ($clearance->each() as $model) {
            $department = isset($model->employee) ? $model->employee->user->department : '';
            $event = new Event();
            $event->id = $model->id;
            $event->title = "Clearance  of " . $model->employee->full_name . '[' . $department . ']';
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->settlement_date));
            $event->backgroundColor = '#f96';
            $events[] = $event;
        }
        $this->updateMenuItems($y);
        return $this->render('_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    /**
     * Lists all Appraisal Calendar models.
     *
     * @return mixed
     */
    public function actionAppraisal($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $reviews = Package::find()->alias('p')
            ->joinWith('employee as e')
            ->where([
            'in',
            'e.state_id',
            [
                Profile::STATE_ACTIVE
            ]
        ])
            ->andWhere([
            '>',
            'p.next_review_date',
            $y . '-01'
        ]);
        $events = [];
        foreach ($reviews->each() as $model) {
            $department = isset($model->employee) ? $model->employee->user->department : '';
            $event = new Event();
            $event->id = $model->id;
            $event->title = $model->employee->full_name . '[' . $department . ']';
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->next_review_date));
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }
        $this->updateMenuItems($y);
        return $this->render('_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    protected function updateMenuItems($y = null)
    {
        $current = $y !== null ? strtotime($y . '-01') : time();

        $prev = date('Y-m', strtotime('-1 month', $current));
        $next = date('Y-m', strtotime('+1 month', $current));
        $this->menu['prev/'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-left"></span>',
            'title' => Yii::t('app', $prev),
            'url' => Url::current([
                'y' => $prev
            ])
            // 'visible' => User::isAdmin ()
        );
        $this->menu['next/'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'title' => Yii::t('app', $next),
            'url' => Url::current([
                'y' => $next
            ])
            // 'visible' => User::isAdmin ()
        );
    }
}

?>