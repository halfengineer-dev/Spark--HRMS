<?php

namespace app\models;

use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 */
class EmailImportForm extends Model {
	public $project_id;
	public $file;
	public $content;
	
	/**
	 *
	 * @return array the validation rules.
	 */
	public function rules() {
		return [ 
				// username and password are both required
		/* 		[ 
						[ 
								'project_id' 
						],
						'required' 
				], */
				
				[ 
						'file',
						'file' 
				],
				[ 
						[ 
								'content' 
						],
						'safe' 
				] 
		
		];
	}
}
