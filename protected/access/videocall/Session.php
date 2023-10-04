<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\videocall;

use app\models\User;

class Session
{

    public static function getAccessFilters()
    {
        return [
            [
                'actions' => [
                    'clear',
                    'delete'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'index',
                    'add',
                    'view',
                    'update',
                    'clone',
                    'ajax',
                    'mass',
                    'start'
                ],
                'allow' => true,
                'ranks' => [
                    '>=9000'
                ]
            ],
            [
                'actions' => [
                    'join',
                    'close'
                ],
                'allow' => true,
                'roles' => [
                    '@'
                ]
            ]
        ];
    }
}

?>
