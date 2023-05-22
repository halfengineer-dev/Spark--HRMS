<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\User;
use Yii;

class LdapController extends TConsoleController
{

    /**
     */
    public function actionIndex()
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
        $search = Yii::$app->ldap->getDefaultProvider()->search();

        $users = $search->users()->get();

        self::log("Searching all users :" . count($users));
        foreach ($users as $user) {

            $id = $user['samaccountname'][0];

            /*
             * $time = Yii::$app->ldap->getDefaultProvider()
             * ->make()
             * ->user()
             * ->getLastLogon($id);
             *
             * $date = date('Y-m-d h:i:s', $time);
             */
            self::log(":   user :" . $id);

            $userQuery = User::find()->where([
                'like',
                'email',
                $id
            ]);

            User::logQuery($userQuery);

            $userModel = $userQuery->one();

            if ($userModel) {
                // delete ldap the user.
                // $user->delete();
                self::log("user :" . $userModel);
                if ($userModel->state_id == User::STATE_DELETED) {
                    if ($this->force) {
                        Yii::$app->ldap->getDefaultProvider()
                            ->make()
                            ->user()
                            ->delete($id);
                    }

                    self::log("Delete  user :" . $id);
                }
            } else {
                self::log("NOT  user :" . $id);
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
        $search = Yii::$app->ldap->getDefaultProvider()->search();

        $users = $search->users()->get();

        self::log("Searching all users :" . count($users));
        foreach ($users as $user) {

            $id = $user['samaccountname'][0];

            /*
             * $time = Yii::$app->ldap->getDefaultProvider()
             * ->make()
             * ->user()
             * ->getLastLogon($id);
             *
             * $date = date('Y-m-d h:i:s', $time);
             */
            self::log(":   user :" . $id);

            $userQuery = User::find()->where([
                'like',
                'email',
                $id
            ]);

            User::logQuery($userQuery);

            $userModel = $userQuery->one();

            if ($userModel) {
                self::log("user :" . $userModel);
                $userModel->ldapStateUpdate();
            } else {
                self::log("NOT  user :" . $id);
            }
        }
    }
}

