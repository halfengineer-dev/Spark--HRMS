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
namespace app\modules\attendance\controllers\api;

use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
#use app\modules\attendance\models\Machine;
use yii\data\ActiveDataProvider;
use app\modules\api\components\ApiBaseController;

/**
 * MachineController implements the API actions for Machine model.
 */
class MachineController extends ApiBaseController
{
    public $modelClass = "app\modules\attendance\models\Machine";
  
   public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'create',
                            'view',
                            'update',
                            'delete'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function actions()
    {
        $actions = parent::actions();
        // unset($actions['create']);
        // unset($actions['update']);
        // unset($actions['delete']);
        // unset($actions['view']);
        // unset($actions['index']);
        return $actions;
    }
 

    /**
     * Updates an existing Machine model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     
    public function actionMyUpdate($id)
    {
    		$data = [ ];
			$model=$this->findModel($id);	
	        if ($model->load(\Yii::$app->request->post())) {
	            
	            if ($model->save()) {
    	            $data ['status'] = self::API_OK;
    				$data ['detail'] = $model;
  
	            } else {
	                $data['error'] = $model->flattenErrors;
	            }
	        } else {
	            $data['error_post'] = 'No Data Posted';
	        }
	        
	        return $data;
    }
*/
}
