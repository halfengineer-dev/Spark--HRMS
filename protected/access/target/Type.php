<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\target;

use app\models\User;

class Type
{

    public static function getAccessFilters()
    {
        return [
            [
                'actions' => [
                    'clear',
                    'delete',
                    'mass'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'add',
                    'clone',
                    'update',
                    'add-goals',
                    'add-all'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::hasRankGreaterThan(10000);
                }
            ],
            [
                'actions' => [
                    'index',
                    'view',
                    'ajax',
                    'report',
                    'user-report'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::hasRankGreaterThan(9000);
                }
            ]
        ];
    }

    public static function isAllowed()
    {
        if (User::hasRankGreaterThan(9000)) {
            return true;
        }
        return false;
    }
}

?>
