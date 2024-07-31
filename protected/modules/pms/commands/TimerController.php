<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Task;
use app\modules\qa\models\Timer as QATimer;
use app\modules\pms\models\Timer;
use app\modules\pms\models\Project;
use app\modules\qa\models\Request;
use app\modules\qa\models\Issue;
use app\modules\pms\models\Withdrawal;

class TimerController extends TConsoleController
{

    public function actionSummary($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log(' Sending Invoice Summary: ' . $date);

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

    public function actionMilestones($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log('Sending Milestones Summary: ' . $date);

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
    public function actionAddTargetRecords($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log('Finding paid invoices from : ' . $date);

        Invoice::addTargetRecords($date);
    }

    /**
     * Add target records of users based on invoices paid in a month
     * pass month as argument
     *
     * @param string $date
     *            [ 2021-09-01]
     */
    public function actionAddTargetRecordMonth($date = null)
    {
        self::log('Arg target $date : ' . $date);
        $dateTime = time();
        if (! empty($date)) {
            $dateTime = strtotime($date);
        }
        self::log('Arg target dateTime : ' . $dateTime);
        $date = date('Y-m-01', $dateTime);
        self::log('Setting target $date : ' . $date);
        $dateMonth = new \DateTime($date);

        for ($i = 0; $i <= 30; $i ++) {
            $dateMonth->modify('+1 day');
            $targetDate = $dateMonth->format('Y-m-d');
            self::log('addTargetRecords : ' . $targetDate);

            Invoice::addTargetRecords($targetDate, true);
        }
    }

    /**
     * Clear Task Timer , QA Timer and QA Issues when project marked as completed and failed
     */
    public function actionCleanup()
    {
        $queryProject = Project::find()->alias('p')->where([
            'in',
            'p.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);

        $queryProject->select('p.id');

        $query = Timer::find()->alias('t')->joinWith('task as p');

        $query->andWhere([
            'in',
            'p.project_id',
            $queryProject
        ]);

        self::log('timers closed : ' . $query->count());

        $query->orderBy('t.id ASC');
        $query->limit(1000);

        foreach ($query->each() as $timer) {
            $timer->delete();
            self::log($timer . ' :deleted  :');
        }
        Request::cleanupTimers($queryProject);
    }

    public function actionStopWhenOut()
    {
        self::log('timers actionStopWhenOut  ');

        $query = Timer::find()->alias('t');

        $query->where([
            'in',
            't.state_id',
            [
                Timer::STATE_START
            ]
        ]);

        self::log('timers running : ' . $query->count());

        $query->orderBy('t.id ASC');

        foreach ($query->each() as $timer) {

            $inStatus = $timer->createdBy->getCurrentlyStatus(true);

            if (! $inStatus) {
                $roaster = $timer->createdBy->profile->getCurrentRoaster();
                $inStatus = $roaster->is_on_site;
            }
            self::log($timer->createdBy . ' :inStatus  :' . $inStatus);

            if (! $inStatus) {
                $timer->stopTimer();
                $timer->updateHistory('stopped When Out');
                self::log($timer->createdBy . ' :stopTimer  :' . $timer);
            }
        }
    }

    public function actionReleaseReport($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        self::log(__FUNCTION__);
        $query = ReleaseSheetItem::find()->where([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_PENDING,
                ReleaseSheetItem::STATE_NOT_RELEASED
            ]
        ])->andWhere([
            'release_date' => $date
        ]);

        self::log('Release Sheet Item: ' . $query->count());

        foreach ($query->each() as $projectRelease) {
            self::log('Project Release: ' . $projectRelease);

            if ($projectRelease->state_id != ReleaseSheetItem::STATE_NOT_RELEASED) {
                $projectRelease->state_id = ReleaseSheetItem::STATE_NOT_RELEASED;
                $projectRelease->updateHistory('AI updated NOT released');
                $projectRelease->save();
            }
        }
        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/release-sheet-report.php', [
            'query' => $query,
            'date' => $date
        ]);
        $managersQuery = User::getUsersByRank(5000);
        $sub = '[Report]' . "Release Summary " . ' [ ' . $date . ' ]';
        foreach ($managersQuery->each() as $manager) {
            EmailQueue::add([
                'to' => $manager->email,
                'subject' => $sub,
                'html' => $html
            ], false);
        }
    }

    public function actionReleasePlan($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        self::log(__FUNCTION__);
        $query = ReleaseSheetItem::find()->alias('rs')
            ->joinWith('project as p')
            ->where([
            'not in',
            'rs.state_id',
            [
                ReleaseSheetItem::STATE_CANCELLED,
                ReleaseSheetItem::STATE_NOT_RELEASED
            ]
        ])
            ->andWhere([
            'rs.release_date' => $date
        ])
            ->andWhere([
            'not in',
            'p.state_id',
            [
                Project::STATE_HOLD
            ]
        ]);

        self::log('Release Sheet Item: ' . $query->count());

        if ($query->count() > 0) {
            $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/release-sheet-report.php', [
                'query' => $query
            ]);
            $managersQuery = User::getUsersByRank(9000);
            $sub = '[Report]' . "Release Plan" . ' [ ' . $date . ' ]';
            foreach ($managersQuery->each() as $manager) {
                EmailQueue::add([
                    'to' => $manager->email,
                    'subject' => $sub,
                    'html' => $html
                ], false);
            }
        }
    }

    public function actionWithdrawal()
    {
        self::log('actionWithdrawal');

        $query = Withdrawal::find()->alias('t');

        $query->where([
            'in',
            't.state_id',
            [
                Withdrawal::STATE_PENDING
            ]
        ]);
        $query->andWhere([
            'not',
            [
                't.payment_link' => null
            ]
        ]);
        self::log('Withdrawals  : ' . $query->count());

        $query->orderBy('t.id ASC');

        foreach ($query->each() as $withdrawal) {
            self::log('Withdrawal  : ' . $withdrawal);
            $withdrawal->checkAndUpdate();
        }
    }
}