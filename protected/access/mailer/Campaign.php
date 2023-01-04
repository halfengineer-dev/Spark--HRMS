<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\mailer;

use app\models\User;

class Campaign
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
                    'add-criteria',
                    'import',
                    'group-import',
                    'process'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ]
        ];
    }
}

?>
