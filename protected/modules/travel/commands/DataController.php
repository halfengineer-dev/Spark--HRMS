<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author : Shiv Charan Panjeta < shiv@toxsl.com >
 *        
 *         All Rights Reserved.
 *         Proprietary and confidential : All information contained herein is, and remains
 *         the property of ToXSL Technologies Pvt. Ltd. and its partners.
 *         Unauthorized copying of this file, via any medium is strictly prohibited.
 *        
 */
namespace app\modules\travel\commands;

use app\components\TConsoleController;
use app\modules\travel\models\Type;

class DataController extends TConsoleController
{

    /**
     * Add types data
     */
    public function actionIndex($count = 1)
    {
        Type::log(__FUNCTION__);

        Type::addData([
            [
                'name' => 'Official Travel',
                'description' => 'Travel undertaken for official company work such as internal meetings, branch visits, or operational activities.',
                'state_id' => Type::STATE_ACTIVE
            ],
            [
                'name' => 'Client Meeting',
                'description' => 'Travel planned for meeting existing or potential clients for business discussions, presentations, or negotiations.',
                'state_id' => Type::STATE_ACTIVE
            ],
            [
                'name' => 'Conference / Seminar',
                'description' => 'Travel for attending conferences, seminars, expos, or industry events for networking and knowledge sharing.',
                'state_id' => Type::STATE_ACTIVE
            ],
            [
                'name' => 'Site Visit',
                'description' => 'Travel conducted to inspect project sites, client locations, vendor facilities, or operational areas.',
                'state_id' => Type::STATE_ACTIVE
            ],
            [
                'name' => 'Training Program',
                'description' => 'Travel arranged for employee participation in training sessions, workshops, or skill development programs.',
                'state_id' => Type::STATE_ACTIVE
            ]
        ]);
    }
}

