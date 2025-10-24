<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk;

use app\components\TModule;
use app\models\User;
use app\modules\helpdesk\assets\HelpdeskAsset;
use app\components\TController;
use app\modules\helpdesk\models\Ticket;

/**
 * helpdesk module definition class
 */
class Module extends TModule
{

    const NAME = 'helpdesk';

    public $controllerNamespace = 'app\modules\helpdesk\controllers';

    /**
     *
     * @inheritdoc
     */
    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if (\Yii::$app instanceof \yii\web\Application) {
                HelpdeskAsset::register(\Yii::$app->getView());
            }
            return true;
        }
        return false;
    }

    public static function subNav()
    {
        return self::addMenu(\Yii::t('app', 'Helpdesk'), '#', 'question-circle ', User::isUser(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'home', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tickets'), '//helpdesk/ticket', 'ticket', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'All Tickets'), '//helpdesk/ticket/all-tickets', 'ticket', User::hasDepartment('IT')),
            TController::addMenu(\Yii::t('app', 'My Tickets'), '//helpdesk/ticket/my', 'ticket', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Pending Tickets'), '//helpdesk/ticket/pending', 'ticket', (User::hasDepartment('IT') || User::hasDepartment('HR'))),
            TController::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'ticket', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Types'), '//helpdesk/type', 'ticket', User::hasDepartment("HR") && User::hasRankGreaterThan(5000))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'helpdesk/<id:\d+>/<title>' => 'helpdesk/post/view'
            // 'helpdesk/post/<id:\d+>/<file>' => 'helpdesk/post/image',
            // 'helpdesk/category/<id:\d+>/<title>' => 'helpdesk/category/type'
        ];
    }

    // // Work Transfer of ticket
    public static function transfer($from_user_id, $to_user_id = null, $softdelete = false)
    {
        $data = [];

        // / get assigned ticket
        $ticketAssigned = Ticket::find()->where([
            'assign_to_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_REJECTED,
                Ticket::STATE_HOLD
            ]
        ]);

        if ($to_user_id != null) {
            foreach ($ticketAssigned->each() as $model) {
                $model->assign_to_id = $to_user_id;
                $model->updateAttributes([
                    'assign_to_id'
                ]);
            }
        }

        $data['Ticket'] = $ticketAssigned->count();

        $data = array_filter($data, function ($item) {

            if ($item == 0) {
                return false;
            }
            return true;
        });
        return $data;
    }

    public static function beforeDelete($user_id)
    {
        Ticket::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }
}
