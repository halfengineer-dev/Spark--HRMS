<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\calling;

use app\models\User;

class Post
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
                    'ajax',
                    'show',
                    'send',
                    'image',
                    'reminder',
                    'unsubscribe',
                    'subscribe'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'show',
                    'image',
                    'unsubscribe',
                    'subscribe'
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
