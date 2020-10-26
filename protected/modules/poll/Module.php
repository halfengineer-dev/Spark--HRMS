<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\poll;

use app\components\TController;
use app\components\TModule;
use app\modules\poll\models\Post;
use app\modules\poll\models\PollUser;

/**
 * poll module definition class
 */
class Module extends TModule
{

    const NAME = 'poll';

    public $controllerNamespace = 'app\modules\poll\controllers';

    // public $defaultRoute = 'poll';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Polls'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//poll', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Posts'), '//poll/post', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Types'), '//poll/type', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'poll/<id:\d+>/<title>' => 'poll/post/view',
            'poll/response/<id:\d+>/<title>' => 'poll/response/view'
        ];
    }

    public static function beforeDelete($user_id)
    {
        PollUser::deleteRelatedAll([
            'user_id' => $user_id
        ]);
        Post::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }
}
