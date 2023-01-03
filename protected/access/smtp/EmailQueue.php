<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\smtp;

use app\models\User;

class EmailQueue
{

    public static function getAccessFilters()
    {
        return [
            [
                'actions' => [
                    'delete',
                    'clear',
                    'mass',
                    'update',
                    'index',
                    'view',
                    'ajax'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'send-now',
                    'show',
                    'image'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::hasRankGreaterThan(1000);
                }
            ],
            [
                'actions' => [
                    'unsubscribe',
                    'subscribe',
                    'show',
                    'image'
                ],
                'allow' => true,
                'roles' => [
                    '?',
                    '*'
                ]
            ]
        ];
    }
}

?>
