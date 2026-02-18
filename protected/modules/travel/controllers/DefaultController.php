<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\travel\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\finance\models\Currency;
use app\modules\travel\models\Accomodation;
use app\modules\travel\models\Booking;
use app\modules\travel\models\Event;
use app\modules\travel\models\Expense;
use app\modules\travel\models\Request;
use app\modules\travel\models\SettingsForm;
use yii\data\ArrayDataProvider;

/**
 * Default controller for the `travel` module
 */
class DefaultController extends TController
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
                            'settings',
                            'report'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR',
                            'Finance'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Renders the index view for the module
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    public static function getLast12Months($years = 0, $months = 0)
    {
        $date = new \DateTime(date('Y-m'));

        $years += 1;
        $date->modify('-' . $years . 'years');
        if ($months) {
            $date->modify('-' . $months . 'months');
        }
        $months = [];
        for ($i = 0; $i < 12; $i++) {
            $date->modify('+1 months');
            $months[] = $date->format('Y-m');
        }

        return $months;
    }

    /**
     * Lists all Summary models.
     *
     * @return mixed
     */
    public function actionReport($years = null, $months = '0')
    {
        // Get available years from Request table
        $minDate = Request::find()->min('created_on');
        $minYear = $minDate ? date('Y', strtotime($minDate)) : date('Y');
        $currentYear = (int) date('Y');
        $yearsList = [];
        for ($i = $currentYear; $i >= (int) $minYear; $i--) {
            $yearsList[$i] = $i;
        }

        $asc_months = [];
        if (empty($years) || $years === '0') {
            // Default: Show rolling last 12 months from today
            $baseDate = new \DateTime('first day of this month');
            for ($i = 11; $i >= 0; $i--) {
                $tempDate = clone $baseDate;
                $tempDate->modify("-$i months");
                $asc_months[] = $tempDate->format('Y-m');
            }
            $years = ''; // Set to empty to match prompt in view
        } else {
            // Specific calendar year selected
            for ($m = 1; $m <= 12; $m++) {
                $asc_months[] = $years . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
            }
        }

        $dataArray = [];
        $request_count_list = [];
        $expense_total_list = [];
        $booking_total_list = [];
        $accomodation_total_list = [];
        $event_total_list = [];

        // For Currency Pie Chart
        $startTime = $asc_months[0] . '-01 00:00:00';
        $endTime = date('Y-m-t', strtotime($asc_months[11])) . ' 23:59:59';
        $currency_data = [];

        foreach ($asc_months as $key) {
            $columns = [];
            $columns['time'] = $key;
            $columns['request_count'] = (int) Request::find()->where([
                'state_id' => Request::STATE_COMPLETE
            ])
                ->andFilterWhere([
                    'like',
                    'created_on',
                    $key
                ])
                ->count();

            // Totals by Category - Only for Completed Requests
            $columns['expense_total'] = (float) Expense::find()->alias('e')
                ->joinWith('request request')
                ->where([
                    'request.state_id' => Request::STATE_COMPLETE
                ])
                ->andFilterWhere([
                    'like',
                    'request.created_on',
                    $key
                ])
                ->andWhere([
                    'e.state_id' => Expense::STATE_APPROVED
                ])
                ->sum('e.amount');

            $columns['booking_total'] = (float) Booking::find()->alias('b')
                ->joinWith('request request')
                ->where([
                    'request.state_id' => Request::STATE_COMPLETE
                ])
                ->andFilterWhere([
                    'like',
                    'request.created_on',
                    $key
                ])
                ->andWhere([
                    'b.state_id' => Booking::STATE_APPROVED
                ])
                ->sum('b.charges + b.extra_charges');

            $columns['accomodation_total'] = (float) Accomodation::find()->alias('a')
                ->joinWith('request request')
                ->where([
                    'request.state_id' => Request::STATE_COMPLETE
                ])
                ->andFilterWhere([
                    'like',
                    'request.created_on',
                    $key
                ])
                ->andWhere([
                    'a.state_id' => Accomodation::STATE_APPROVED
                ])
                ->sum('a.charges + a.extra_charges');

            $columns['event_total'] = (float) Event::find()->alias('ev')
                ->joinWith('request request')
                ->where([
                    'request.state_id' => Request::STATE_COMPLETE
                ])
                ->andFilterWhere([
                    'like',
                    'request.created_on',
                    $key
                ])
                ->andWhere([
                    'ev.state_id' => Event::STATE_APPROVED
                ])
                ->sum('ev.charges + ev.extra_charges');

            $columns['total_cost'] = $columns['expense_total'] + $columns['booking_total'] + $columns['accomodation_total'] + $columns['event_total'];

            $dataArray[$key] = $columns;

            $request_count_list[$key] = $columns['request_count'];
            $expense_total_list[$key] = $columns['expense_total'];
            $booking_total_list[$key] = $columns['booking_total'];
            $accomodation_total_list[$key] = $columns['accomodation_total'];
            $event_total_list[$key] = $columns['event_total'];
        }

        // Aggregate by Currency for the entire period - Only for Completed Requests
        $results = [];
        $queries = [
            [
                'class' => Expense::class,
                'field' => 'm.amount'
            ],
            [
                'class' => Booking::class,
                'field' => 'm.charges + m.extra_charges'
            ],
            [
                'class' => Accomodation::class,
                'field' => 'm.charges + m.extra_charges'
            ],
            [
                'class' => Event::class,
                'field' => 'm.charges + m.extra_charges'
            ]
        ];

        foreach ($queries as $config) {
            $modelClass = $config['class'];
            $field = $config['field'];

            $rows = $modelClass::find()->select([
                'm.currency_id',
                "SUM($field) as total"
            ])
                ->alias('m')
                ->joinWith('request request')
                ->where([
                    'between',
                    'request.created_on',
                    $startTime,
                    $endTime
                ])
                ->andWhere([
                    'request.state_id' => Request::STATE_COMPLETE
                ])
                ->andWhere([
                    'm.state_id' => $modelClass::STATE_APPROVED
                ])
                ->groupBy('m.currency_id')
                ->asArray()
                ->all();

            foreach ($rows as $row) {
                if (!isset($results[$row['currency_id']])) {
                    $results[$row['currency_id']] = 0;
                }
                $results[$row['currency_id']] += (float) $row['total'];
            }
        }

        foreach ($results as $currency_id => $total) {
            $currency = Currency::findOne($currency_id);
            $currency_data[] = [
                'name' => $currency ? $currency->name : "Currency ID: " . $currency_id,
                'y' => $total
            ];
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataArray,
            'pagination' => false
        ]);

        return $this->render('report', [
            'items' => $dataProvider,
            'request_count' => $request_count_list,
            'expense_total' => $expense_total_list,
            'booking_total' => $booking_total_list,
            'accomodation_total' => $accomodation_total_list,
            'event_total' => $event_total_list,
            'currency_data' => $currency_data,
            'years' => $years,
            'yearsList' => $yearsList,
            'asc_months' => $asc_months,
            'months' => $months
        ]);
    }

    public function actionSettings()
    {
        $model = new SettingsForm();

        if ($model->load(\Yii::$app->request->post())) {
            if ($model->validate() && $model->save()) {

                return $this->redirect([
                    'settings'
                ]);
            }
        }
        return $this->render('settings', [
            'model' => $model
        ]);
    }
}
