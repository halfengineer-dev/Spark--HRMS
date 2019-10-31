<?php
namespace app\modules\pms\commands;

use app\models\User;
use app\modules\pms\models\Client;
use app\modules\pms\models\ProjectStatus;
use yii\base\Exception;
use yii\console\Controller;
use app\modules\pms\models\ReleaseSheet;

class ProjectController extends Controller
{

    public function actionClientState()
    {
        $clients = Client::find();
        foreach ($clients->each() as $client) {
            User::log("Updating client state " . $client);
            $client->state_id = $client->state_id + 1;
            $client->updateAttributes([
                'state_id'
            ]);
        }
    }

    /**
     * Update all employee's project status whose project status are in submitted state and no action is performed on these status
     */
    public function actionUpdateState()
    {
        $date = date("Y-m-d", strtotime("-3 day"));

        $users = User::findActive();
        foreach ($users->each() as $user) {
            User::log("Updating user status " . $user);
            try {
                $query = ProjectStatus::find()->where([
                    'state_id' => ProjectStatus::STATE_SUBMITTED,
                    'created_by_id' => $user->id
                ])
                    ->andWhere([
                    '<=',
                    'date',
                    $date
                ])
                    ->orderBy('id asc')
                    ->count();

                if ($query >= 2) {
                    ProjectStatus::updateAll([
                        'state_id' => ProjectStatus::STATE_REJECTED
                    ], [
                        'state_id' => ProjectStatus::STATE_SUBMITTED,
                        'created_by_id' => $user->id
                    ]);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    /**
     * create birthday post
     *
     * @return string
     */
    public function actionReleaseDate()
    {
        $itemsQuery = ReleaseSheet::find();

        foreach ($itemsQuery->each() as $item) {

            foreach ($item->getReleaseSheetItems()->each() as $releaseItem) {

                $releaseItem->release_date = $item->date;

                $releaseItem->updateAttributes([
                    'release_date'
                ]);
            }
        }
    }
}

