<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\attendance\models\Event as EventModel;

/**
 * Event represents the model behind the search form about `app\modules\attendance\models\Event`.
 */
class Event extends EventModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'event_type_id',
                    'machine_event_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'time',
                    'user_id',
                    'created_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        return true;
    }
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = EventModel::find()->alias('e')->joinWith('user as u');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'e.event_type_id' => $this->event_type_id,
            'e.time' => $this->time,
            'e.machine_event_id' => $this->machine_event_id,
            'e.created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'e.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'e.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ]);
        
        return $dataProvider;
    }
}
