<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\User;
use Yii;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

class LdapController extends TConsoleController
{

    /**
     */
    public function actionCleanup()
    {
        self::log('Ldap listing ');

        if (! defined('ENABLE_LDAP')) {
            self::log('Ldap NOT enabled ');
            return true;
        }

        if (! Yii::$app->ldap->connect()) {
            // error
            self::log('Ldap connection failed');
        }
        $users = LdapUser::get();

        self::log("Searching all users :" . count($users));
        foreach ($users as $user) {

            self::log(":   user :" . $user->email);

            $userQuery = User::find()->where([
                'email' => $user->email
            ]);

            User::logQuery($userQuery);

            $userModel = $userQuery->one();

            if ($userModel) {
                // delete ldap the user.
                // $user->delete();
                self::log("user :" . $userModel);
                if ($userModel->state_id == User::STATE_DELETED) {
                    if ($this->force) {
                        $user->delete();
                    }

                    self::log("Delete  user :" . $userModel->id);
                }
            } else {
                self::log("NOT  user :" . $user);
            }
        }
    }

    /**
     */
    public function actionSync()
    {
        self::log('Ldap unban listing ');

        if (! defined('ENABLE_LDAP')) {
            self::log('Ldap NOT enabled ');
            return true;
        }

        if (! Yii::$app->ldap->connect()) {
            // error
            self::log('Ldap connection failed');
        }
        $users = LdapUser::get();

        self::log("Searching all users :" . count($users));
        foreach ($users as $user) {

            self::log(":   user :" . $user->email);

            $userQuery = User::find()->where([
                'email' => $user->email
            ]);

            User::logQuery($userQuery);

            $userModel = $userQuery->one();

            if ($userModel) {
                self::log("user :" . $userModel);
                $userModel->ldapStateUpdate();
            } else {
                self::log("NOT  user :" . $user);
            }
        }
    }
}

