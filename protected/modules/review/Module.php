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
namespace app\modules\review;

use app\components\TModule;
use app\modules\review\models\Goal;
use app\components\TController;
use app\models\User;

/**
 * review module definition class
 */
class Module extends TModule
{

    const NAME = 'review';

    public $controllerNamespace = 'app\modules\review\controllers';

    // public $defaultRoute = 'review';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Reviews'), '#', 'star ', User::hasRankGreaterThan('1000'), [
            TController::addMenu(\Yii::t('app', 'Home'), '//review', 'home', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Goals'), '//review/goal/manage', 'bullseye', User::hasDepartment('HR')),
            TController::addMenu(\Yii::t('app', 'Pending Team Goals'), '//review/goal/team-pending', 'bullseye', User::hasRankGreaterThan('5000')),
            TController::addMenu(\Yii::t('app', 'Missing Goals'), '//review/goal/pending-goals', 'bullseye', User::hasDepartment('HR')),
            TController::addMenu(\Yii::t('app', 'Pending Appraisals'), '//review/goal/expired-goals', 'bullseye', User::hasDepartment('HR')),
            TController::addMenu(\Yii::t('app', 'Pending Packages'), '//employee/package/pending-packages', 'bullseye', User::hasAccess(5000, 'HR')),
            TController::addMenu(\Yii::t('app', 'Feedbacks'), '//review/feedback', 'comments-o', User::hasRankGreaterThan('1000')),
            TController::addMenu(\Yii::t('app', 'Low Performance'), '//review/feedback/low-performance', 'comments', User::hasRankGreaterThan('1000')),
            TController::addMenu(\Yii::t('app', 'Team Feedbacks'), '//review/feedback/team-monthly-review', 'comments', User::hasRankGreaterThan('1000'))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'review/<id:\d+>/<title>' => 'review/post/view',
     * // 'review/post/<id:\d+>/<file>' => 'review/post/image',
     * //'review/category/<id:\d+>/<title>' => 'review/category/type'
     *
     * ];
     * }
     */
    public static function beforeDelete($user_id)
    {
        $query = Goal::find()->where([
            'user_id' => $user_id,
            'state_id' => Goal::STATE_DEFINED
        ]);

        foreach ($query->each() as $goal) {
            $goal->state_id = Goal::STATE_DELETED;
            $goal->save();
        }
    }

    public static function transfer($from_user_id, $to_user_id = null, $softdelete = false)
    {
        $data = [];

        $query = Goal::find()->where([
            'user_id' => $from_user_id,
            'state_id' => Goal::STATE_DEFINED
        ]);

        $data['review'] = $query->count();

        if ($softdelete) {
            foreach ($query->each() as $goal) {
                $goal->state_id = Goal::STATE_DELETED;
                $goal->save();
            }
        }
        return $data;
    }
}
