<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\modules\pms\models\Invoice;
use app\models\User;
use app\modules\pms\models\Milestone;
use app\modules\target\models\Goal;
use app\modules\target\models\Record;
use app\modules\target\models\User as TargetUser;

class TimerController extends TConsoleController
{

    public function actionSummary()
    {
        self::log(' Sending Invoice Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Invoice::find()->alias('t')
            ->andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-invoices.php', [
            'query' => $query
        ]);
        $managersQuery = User::getUsersByRank(10000);
        $sub = '[Report]' . "Invoice Summary" . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
        }
    }

    public function actionMilestones()
    {
        self::log('Sending Milestones Summary');
        $date = date('Y-m-d', strtotime('-1 day'));

        $query = Milestone::find()->alias('t')->andWhere([
            'DATE(t.actual_end_date)' => $date
        ]);

        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/daily-milestones.php', [
            'query' => $query
        ]);
        $managersQuery = User::getUsersByRank(10000);
        $sub = '[Report]' . "Milestones Summary" . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
        }
    }
    
    /**
     * Add target records of users based on invoices paid in a week
     */
    public function actionAddTargetRecords()
    {
        $day = date('l');
        if ($day == 'Sunday') {
            self::log('Finding paid invoices from : ' . date('Y-m-d', strtotime("-7 days")) . ' to ' . date('Y-m-d'));
            $invoices = Invoice::find()->where([
                'state_id' => Invoice::STATE_PAID
            ])->andWhere([
                'between',
                'DATE(paid_on)',
                date('Y-m-d', strtotime("-7 days")),
                date('Y-m-d')
            ]);
            self::log('Invoices found: ' . $invoices->count());
            if ($invoices->count() != 0) {
                foreach ($invoices->each() as $invoice) {
                    $user_id = $invoice->project->manager_id;
                    $target_user = TargetUser::findActive()->andWhere([
                        'user_id' => $user_id
                    ])->one();
                    if ($target_user) {
                        self::log('Target User ID : ' . $user_id);
                        $goal = Goal::find()->where([
                            'user_id' => $target_user->id,
                            'state_id' => Goal::STATE_DEFINED
                        ])->one();
                        self::log('Goal found : ' . $goal->id);
                        if ($goal) {
                            // checks if already target record created for this date
                            $record = Record::find()->where([
                                'user_id' => $target_user->id,
                                'record_date' => date('Y-m-d'),
                                'goal_id' => $goal->id
                            ])->one();
                            if ($record) {
                                $record->result += $invoice->amount;
                            } else {
                                self::log('Creating new Record');
                                $record = new Record();
                                $record->goal_id = $goal->id;
                                $record->user_id = $target_user->id;
                                $record->type_id = $goal->type_id;
                                $record->result = $invoice->amount;
                                $record->state_id = Record::STATE_ACTIVE;
                            }
                            if (! $record->save()) {
                                $record->getErrorsString();
                                continue;
                            }
                            self::log('Record created: ' . $record->id);
                        } else {
                            self::log('No Goal found');
                            continue;
                        }
                    } else {
                        self::log('No Target User found');
                        continue;
                    }
                }
            } else {
                self::log('No Invoice found');
            }
        }
    }
}