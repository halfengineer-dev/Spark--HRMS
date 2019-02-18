<?php

namespace app\models;

use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 */
class UserTransferForm extends Model {
	public $from;
	public $to;
	
	/**
	 *
	 * @return array the validation rules.
	 */
	public function rules() {
		return [ 
				// sender and reciever are both required
				[ 
						[ 
								'from',
								'to' 
						],
						'required' 
				],
				[ 
						'to',
						'compare',
						'compareAttribute' => 'from',
						'operator' => '!=',
						'message' => 'From and To cannot be same.' 
				] 
		];
	}
}
