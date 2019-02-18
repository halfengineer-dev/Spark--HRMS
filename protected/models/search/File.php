<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\File as FileModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * File represents the model behind the search form about `app\models\File`.
 */
class File extends FileModel {
	/**
	 * @inheritdoc
	 */
	public function rules() {
		return [ 
				[ 
						[ 
								'id',
								'size',
								'model_id',
								'project_id',
								'created_by_id' 
						],
						'integer' 
				],
				[ 
						[ 
								'name',
								'key',
								'model_type',
								'type_id',
								'create_time' 
						],
						'safe' 
				] 
		];
	}
	
	/**
	 * @inheritdoc
	 */
	public function scenarios() {
		// bypass scenarios() implementation in the parent class
		return Model::scenarios ();
	}
	public function beforeValidate() {
		return true;
	}
	/**
	 * Creates data provider instance with search query applied
	 *
	 * @param array $params        	
	 *
	 * @return ActiveDataProvider
	 */
	public function search($params) {
		$query = FileModel::find ();
		
		$dataProvider = new ActiveDataProvider ( [ 
				'query' => $query,
				'sort' => [ 
						'defaultOrder' => [ 
								'id' => SORT_DESC 
						] 
				] 
		] );
		
		if (! ($this->load ( $params ) && $this->validate ())) {
			return $dataProvider;
		}
		
		$query->andFilterWhere ( [ 
				'id' => $this->id,
				'size' => $this->size,
				'model_id' => $this->model_id,
				'project_id' => $this->project_id,
				'create_time' => $this->create_time,
				'created_by_id' => $this->created_by_id 
		] );
		
		$query->andFilterWhere ( [ 
				'like',
				'name',
				$this->name 
		] )->andFilterWhere ( [ 
				'like',
				'key',
				$this->key 
		] )->andFilterWhere ( [ 
				'like',
				'model_type',
				$this->model_type 
		] )->andFilterWhere ( [ 
				'like',
				'type_id',
				$this->type_id 
		] );
		
		return $dataProvider;
	}
}
