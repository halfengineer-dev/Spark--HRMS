<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\commands;

use app\components\TConsoleController;
use app\components\helpers\TArrayHelper;
use app\models\User;
use yii\console\ExitCode;
use app\modules\gitlab\models\Node;

class GitAccessController extends TConsoleController
{

    public $id = null;

    public $email = null;

    public function options($actionID)
    {
        return TArrayHelper::merge(parent::options($actionID), [
            'id',
            'email'
        ]);
    }

    public function optionAliases()
    {
        return TArrayHelper::merge(parent::optionAliases(), [
            'i' => 'id',
            'e' => 'email'
        ]);
    }

    /**
     * State change using email or id
     *
     * @param
     *            -e -p
     * @tutorial php console.php user/state -e=user@jischool.com
     *          
     * @return number
     */
    public function actionState($state_id)
    {
        if (is_null($this->email) && is_null($this->id)) {
            self::log('User ID or Email required ! (Hint -e=  or -i=)');
            return ExitCode::DATAERR;
        }

        $model = User::find()->andFilterWhere([
            'email' => $this->email,
            'id' => $this->id
        ])->one();

        if (is_null($model)) {
            self::log('User not found');
            return ExitCode::NOUSER;
        }

        self::log($model . ' = ' . $model->getState());
        $model->state_id = $state_id;
        self::log($model . ' =next = ' . $model->getState());

        if ($model->validate()) {
            self::log('Validate Failed' . $model->errorsString);
            return ExitCode::DATAERR;
        }

        if (! $model->save(false)) {
            self::log('state not changed ');
            return ExitCode::DATAERR;
        }

        self::log($model . ' =  successfully changed !');

        return ExitCode::OK;
    }

    /**
     * unblock user .
     * php console.php git-access/unblock
     *
     * @return boolean
     */
    public function actionUnblock($id)
    {
        $user = User::findOne($id);

        Node::blockUser($user, 0);
    }

/**
 * automatically set attendance based on user status.
 * php console.php git-access/auto-lock
 *
 * @return boolean public function actionAutoLock()
 *         {
 *         $query = User::findActive();
 *         $query->andWhere([
 *         '!=',
 *         'role_id',
 *         User::ROLE_ADMIN
 *         ]);
 *         $query->andWhere([
 *         '!=',
 *         'id',
 *         1
 *         ]);
 *         self::log(__FUNCTION__ . ' User count for ' . $query->count());
 *        
 *         foreach ($query->each() as $user) {
 *        
 *         $roaster = $user->profile->getCurrentRoaster();
 *        
 *         if ($user->id != 587 && $roaster != null && ! $roaster->is_on_site) {
 *        
 *         $hr = (int) date('G');
 *        
 *         $dayName = date('l');
 *        
 *         if ($hr > 20 || $hr < 8 || ($dayName == 'Sunday')) {
 *         $user->state_id = User::STATE_BANNED;
 *         self::log($user . ' User State ' . $user->getState());
 *         }
 *        
 *         // Lock at 8 PM and unlock at 8 AM
 *         $user->ldapStateUpdate();
 *         }
 *         }
 *         }
 */
}

