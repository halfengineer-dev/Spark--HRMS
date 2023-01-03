<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\access\mailer;

use app\models\User;

class Template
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
                    'editor',
                    'show',
                    'save',
                    'save-exit',
                    'preview',
                    'image',
                    'thumbnail',
                    'gallery',
                    'export',
                    'import'
                ],
                'allow' => true,
                'matchCallback' => function () {
                    return User::isAdmin();
                }
            ],
            [
                'actions' => [
                    'image',
                    'thumbnail'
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
