<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\Calendar as CalendarModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Calendar represents the model behind the search form about `app\models\Calendar`.
 */
class Calendar extends CalendarModel {
	/**
	 * @inheritdoc
	 */
	public function rules() {
		return [ 
				[ 
						[ 
								'id',
								'type_id',
								'model_id',
								'state_id',
								'created_by_id' 
						],
						'integer' 
				],
				[ 
						[ 
								'day_time',
								'event',
								'model_type',
								'created_on' 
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
		$query = CalendarModel::find ();
		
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
				'day_time' => $this->day_time,
				'type_id' => $this->type_id,
				'model_id' => $this->model_id,
				'state_id' => $this->state_id,
				'created_on' => $this->created_on,
				'created_by_id' => $this->created_by_id 
		] );
		
		$query->andFilterWhere ( [ 
				'like',
				'event',
				$this->event 
		] )->andFilterWhere ( [ 
				'like',
				'model_type',
				$this->model_type 
		] );
		
		return $dataProvider;
	}
}
