<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\target;

use app\models\User;

class Record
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
                    'update'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::hasRankGreaterThan(10000);
                }
            ],
            [
                'actions' => [
                    'index',
                    'user-records',
                    'view',
                    'ajax'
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
