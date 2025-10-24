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
 */
namespace app\modules\todo;

use app\components\TController;
use app\components\TModule;
use app\modules\todo\assets\TodoAssets;
use app\models\User;

/**
 * todo module definition class
 */
class Module extends TModule
{

    const NAME = 'todo';

    public $controllerNamespace = 'app\modules\todo\controllers';

    /**
     *
     * @inheritdoc
     */
    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if (\Yii::$app instanceof \yii\web\Application) {
                TodoAssets::register(\Yii::$app->getView());
            }
            return true;
        }
        return false;
    }

    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'TO-DO'), '//todo/task', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Category'), '//todo/category', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'List'), '//todo/task', 'lock', User::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
}
