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
     * Daily consumption
     */
    public function actionConsumption($date = null)
    {
        $date = $date ?: date('Y-m-d');
        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {
            $dataArray = array_merge($dataArray, $meter->calculateConsumption($date, $date, 'daily'));
        }

        return $this->render('consumption', [
            'items' => $dataArray,
            'date' => $date
        ]);
    }

    /**
     * Weekly consumption
     */
    public function actionWeekly($date = null)
    {
        $date = $date ?: date('Y-m-d');
        $week_end = $date;
        $week_start = date('Y-m-d', strtotime($date . ' -6 days'));

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {
            $currentDate = $week_start;
            while (strtotime($currentDate) <= strtotime($week_end)) {
                $dayData = $meter->calculateConsumption($currentDate, $currentDate, 'daily');
                $dataArray = array_merge($dataArray, $dayData);
                $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
            }
        }

        return $this->render('weekly-consumption', [
            'items' => $dataArray,
            'week_start' => $week_start,
            'week_end' => $week_end
        ]);
    }

    /**
     * Monthly consumption
     */
    public function actionMonthly($month = null)
    {
        $month = $month ?: date('Y-m');
        $start = $month . '-01';
        $today = date('Y-m-d');
        $end = min($today, date('Y-m-t', strtotime($start)));

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {
            $weekStart = $start;

            while (strtotime($weekStart) <= strtotime($end)) {
                $weekEnd = date('Y-m-d', min(strtotime($weekStart . ' +6 days'), strtotime($end)));
                $readings = $meter->getReadingsBetween($weekStart, $weekEnd);
                if (! empty($readings)) {
                    $dataArray[] = $meter->calculateConsumption($weekStart, $weekEnd, 'monthly');
                }

                $weekStart = date('Y-m-d', strtotime($weekEnd . ' +1 day'));
            }
        }

        usort($dataArray, function ($a, $b) {
            return strtotime($b['period_start']) <=> strtotime($a['period_start']);
        });
        return $this->render('monthly-consumption', [
            'items' => $dataArray,
            'month' => $month,
            'upto' => $today
        ]);
    }

    /**
     * Yearly consumption
     */
    /**
     * Yearly consumption aggregated by month
     */
    public function actionYearly($year = null)
    {
        $year = $year ?: date('Y');
        $startOfYear = $year . '-01-01';
        $endOfYear = $year . '-12-31';
        $today = date('Y-m-d');

        $meters = Meter::find()->all();
        $dataArray = [];

        foreach ($meters as $meter) {
            $monthStart = $startOfYear;

            while (strtotime($monthStart) <= strtotime(min($endOfYear, $today))) {
                $monthEnd = date('Y-m-t', strtotime($monthStart));
                $monthEnd = min($monthEnd, $today);

                $readings = $meter->getReadingsBetween($monthStart, $monthEnd);
                if (! empty($readings)) {
                    $dataArray[] = $meter->calculateConsumption($monthStart, $monthEnd, 'monthly');
                }

                $monthStart = date('Y-m-01', strtotime($monthStart . ' +1 month'));
            }
        }

        usort($dataArray, function ($a, $b) {
            return strtotime($b['period_start']) <=> strtotime($a['period_start']);
        });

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
