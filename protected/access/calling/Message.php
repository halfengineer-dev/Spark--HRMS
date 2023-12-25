<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\calling;

use app\models\User;

class Message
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
                    'send-now',
                    'parse',
                    'send',
                    'chat',
                    'reply'
                ],
                'allow' => true,
                'ranks' => [
                    '>=9000'
                ]
            ],
            [
                'actions' => [
                    'send',
                    'chat',
                    'reply'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::hasAccess(5000);
                }
            ]
        ];
    }
}

?>
