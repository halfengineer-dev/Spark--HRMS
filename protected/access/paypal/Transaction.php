<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\paypal;

use app\models\User;

class Transaction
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
                    'process',
                    'success',
                    'error',
                    'share',
                    'qrcode'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'add',
                    'process',
                    'success',
                    'error',
                    'share',
                    'qrcode'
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
