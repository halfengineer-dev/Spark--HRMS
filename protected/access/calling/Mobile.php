<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\calling;

use app\models\User;

class Mobile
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
                    'index',
                    'add',
                    'view',
                    'update',
                    'clone',
                    'click',
                    'whatsapp',
                    'guest'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'call'
                ],
                'allow' => true,
                'matchCallback' => function () {
                return User::hasAccess(5000, 'HR') || User::hasAccess(9000, 'PC')  || User::hasAccess(1000, 'Finance');
                }
            ],
            [
                'actions' => [
                    'guest'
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
