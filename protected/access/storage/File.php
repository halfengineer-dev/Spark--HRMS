<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\storage;

use app\models\User;

class File
{

    public static function getAccessFilters()
    {
        return [
            [
                'actions' => [
                    'clear',
                    'update',
                    'delete',
                    'index'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'add',
                    'view',
                    'update',
                    'clone',
                    'ajax',
                    'upload',
                    'project',
                    'detail'
                ],
                'allow' => true,
                'groups' => [
                    'HR',
                    'Directors',
                    'PC'
                ]
            ],
            [
                'actions' => [
                    'view',
                    'project'
                ],
                'allow' => true,
                'roles' => [
                    '@'
                ]
            ],
            [
                'actions' => [
                    'image',
                    'upload',
                    'upload-image'
                ],
                'allow' => true,
                'roles' => [
                    '?',
                    '*',
                    '@'
                ]
            ]
        ];
    }
}

?>
