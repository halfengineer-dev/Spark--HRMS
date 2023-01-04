<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\emailreader;

use app\models\User;

class Rule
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
                    'ajax',
                    'clone',
                    'export',
                    'run',
                    'import',
                    'test'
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
