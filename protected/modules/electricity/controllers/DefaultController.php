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
namespace app\modules\electricity\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\electricity\models\Meter;
use app\modules\electricity\models\Reading;
use app\modules\electricity\models\SettingsForm;
use app\modules\electricity\models\Charges;

/**
 * Default controller for the `electricity` module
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
                            'consumption',
                            'settings'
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
        $meters = Meter::find()->with('readings')->all();

        $dailyCurrent = [];
        $dailyPrevious = [];
        $monthlyCurrent = [];
        $monthlyPrevious = [];

        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $currMonth = date('m');
        $currYear = date('Y');

        $prevMonth = date('m', strtotime('-1 month'));
        $prevYear = date('Y', strtotime('-1 month'));

        foreach ($meters as $meter) {
            $dailyCurrent[$meter->meter_number] = $meter->getDailyConsumption($today);
            $dailyPrevious[$meter->meter_number] = $meter->getDailyConsumption($yesterday);

            $monthlyCurrent[$meter->meter_number] = $meter->getMonthlyConsumption($currMonth, $currYear);
            $monthlyPrevious[$meter->meter_number] = $meter->getMonthlyConsumption($prevMonth, $prevYear);
        }

        return $this->render('index', [
            'meters' => $meters,
            'dailyCurrent' => $dailyCurrent,
            'dailyPrevious' => $dailyPrevious,
            'monthlyCurrent' => $monthlyCurrent,
            'monthlyPrevious' => $monthlyPrevious
        ]);
    }

    /**
     * Daily Electricity Consumption
     */
    public function actionConsumption($date = null)
    {
        if (! $date) {
            $date = date('Y-m-d');
        }

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {
            $previous = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                '<',
                'date',
                $date
            ])
                ->orderBy([
                'date' => SORT_DESC,
                'time' => SORT_DESC
            ])
                ->one();
            $previousValue = $previous->value ?? 0;
            $currentReadings = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1,
                'date' => $date
            ])
                ->orderBy([
                'time' => SORT_ASC
            ])
                ->all();

            $currentValue = $previousValue;
            foreach ($currentReadings as $r) {
                $currentValue += $r->value;
            }

            $consumption = $currentValue - $previousValue;
            $charge = Charges::find()->where([
                'type_id' => $meter->id,
                'state_id' => Charges::STATE_ACTIVE
            ])
                ->andWhere([
                '<=',
                'valid_from',
                $date
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'valid_to',
                    $date
                ],
                [
                    'valid_to' => null
                ]
            ])
                ->orderBy([
                'valid_from' => SORT_DESC
            ])
                ->one();

            $unitRate = $charge ? $charge->unit_rate : 0;
            $cost = $consumption * $unitRate;

            $dataArray[] = [
                'meter_name' => $meter->title,
                'meter_number' => $meter->meter_number,
                'date' => $date,
                'previous_reading' => $previousValue,
                'current_reading' => $currentValue,
                'consumption' => $consumption,
                'unit_rate' => $unitRate,
                'cost' => $cost
            ];
        }

        return $this->render('consumption', [
            'items' => $dataArray,
            'date' => $date
        ]);
    }

    /**
     * Weekly Electricity Consumption
     */
    public function actionWeekly($date = null)
    {
        if (! $date) {
            $date = date('Y-m-d');
        }

        $week_end = $date;
        $week_start = date('Y-m-d', strtotime($date . ' -6 days'));

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {

            // Previous reading (before week start)
            $previous = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                '<',
                'date',
                $week_start
            ])
                ->orderBy([
                'date' => SORT_DESC,
                'time' => SORT_DESC
            ])
                ->one();
            $previousValue = $previous->value ?? 0;

            // Current reading (sum of all readings in week)
            $currentReadings = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                'between',
                'date',
                $week_start,
                $week_end
            ])
                ->orderBy([
                'date' => SORT_ASC,
                'time' => SORT_ASC
            ])
                ->all();

            $currentValue = $previousValue;
            foreach ($currentReadings as $r) {
                $currentValue += $r->value;
            }

            $consumption = $currentValue - $previousValue;

            // Get latest charge
            $charge = Charges::find()->where([
                'type_id' => $meter->id,
                'state_id' => Charges::STATE_ACTIVE
            ])
                ->andWhere([
                '<=',
                'valid_from',
                $week_end
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'valid_to',
                    $week_end
                ],
                [
                    'valid_to' => null
                ]
            ])
                ->orderBy([
                'valid_from' => SORT_DESC
            ])
                ->one();

            $unitRate = $charge ? $charge->unit_rate : 0;
            $cost = $consumption * $unitRate;

            $dataArray[] = [
                'meter_name' => $meter->title,
                'meter_number' => $meter->meter_number,
                'week_start' => $week_start,
                'week_end' => $week_end,
                'previous_reading' => $previousValue,
                'current_reading' => $currentValue,
                'consumption' => $consumption,
                'unit_rate' => $unitRate,
                'cost' => $cost
            ];
        }

        return $this->render('weekly-consumption', [
            'items' => $dataArray,
            'week_start' => $week_start,
            'week_end' => $week_end
        ]);
    }

    /**
     * Monthly Electricity Consumption
     */
    public function actionMonthly($month = null)
    {
        if (! $month) {
            $month = date('Y-m');
        }

        $month_start = $month . '-01';
        $month_end = date('Y-m-t', strtotime($month_start));

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {

            // Previous reading (before month start)
            $previous = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                '<',
                'date',
                $month_start
            ])
                ->orderBy([
                'date' => SORT_DESC,
                'time' => SORT_DESC
            ])
                ->one();
            $previousValue = $previous->value ?? 0;

            // Current reading (sum of all readings in month)
            $currentReadings = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                'between',
                'date',
                $month_start,
                $month_end
            ])
                ->orderBy([
                'date' => SORT_ASC,
                'time' => SORT_ASC
            ])
                ->all();

            $currentValue = $previousValue;
            foreach ($currentReadings as $r) {
                $currentValue += $r->value;
            }

            $consumption = $currentValue - $previousValue;

            // Get latest charge
            $charge = Charges::find()->where([
                'type_id' => $meter->id,
                'state_id' => Charges::STATE_ACTIVE
            ])
                ->andWhere([
                '<=',
                'valid_from',
                $month_end
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'valid_to',
                    $month_start
                ],
                [
                    'valid_to' => null
                ]
            ])
                ->orderBy([
                'valid_from' => SORT_DESC
            ])
                ->one();

            $unitRate = $charge ? $charge->unit_rate : 0;
            $cost = $consumption * $unitRate;

            $dataArray[] = [
                'meter_name' => $meter->title,
                'meter_number' => $meter->meter_number,
                'month_start' => $month_start,
                'month_end' => $month_end,
                'previous_reading' => $previousValue,
                'current_reading' => $currentValue,
                'consumption' => $consumption,
                'unit_rate' => $unitRate,
                'cost' => $cost
            ];
        }

        return $this->render('monthly-consumption', [
            'items' => $dataArray,
            'month' => $month
        ]);
    }

    /**
     * Yearly Electricity Consumption
     */
    public function actionYearly($year = null)
    {
        if (! $year) {
            $year = date('Y');
        }

        $year_start = $year . '-01-01';
        $year_end = $year . '-12-31';

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {

            // Previous reading (before year start)
            $previous = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                '<',
                'date',
                $year_start
            ])
                ->orderBy([
                'date' => SORT_DESC,
                'time' => SORT_DESC
            ])
                ->one();
            $previousValue = $previous->value ?? 0;

            // Current reading (sum of all readings in year)
            $currentReadings = Reading::find()->where([
                'meter_id' => $meter->id,
                'state_id' => 1
            ])
                ->andWhere([
                'between',
                'date',
                $year_start,
                $year_end
            ])
                ->orderBy([
                'date' => SORT_ASC,
                'time' => SORT_ASC
            ])
                ->all();

            $currentValue = $previousValue;
            foreach ($currentReadings as $r) {
                $currentValue += $r->value;
            }

            $consumption = $currentValue - $previousValue;

            // Get latest charge
            $charge = Charges::find()->where([
                'type_id' => $meter->id,
                'state_id' => Charges::STATE_ACTIVE
            ])
                ->andWhere([
                '<=',
                'valid_from',
                $year_end
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'valid_to',
                    $year_start
                ],
                [
                    'valid_to' => null
                ]
            ])
                ->orderBy([
                'valid_from' => SORT_DESC
            ])
                ->one();

            $unitRate = $charge ? $charge->unit_rate : 0;
            $cost = $consumption * $unitRate;

            $dataArray[] = [
                'meter_name' => $meter->title,
                'meter_number' => $meter->meter_number,
                'year_start' => $year_start,
                'year_end' => $year_end,
                'previous_reading' => $previousValue,
                'current_reading' => $currentValue,
                'consumption' => $consumption,
                'unit_rate' => $unitRate,
                'cost' => $cost
            ];
        }

        return $this->render('yearly-consumption', [
            'items' => $dataArray,
            'year' => $year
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
