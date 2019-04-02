<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\attendance\models\Record as RecordModel;

/**
 * Record represents the model behind the search form about `app\modules\attendance\models\Record`.
 */
class Record extends RecordModel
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
                    'user_id',
                    'type_id',
                    'state_id',
                    'is_verified',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'in_time',
                    'out_time',
                    'total_working_hours',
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
    public function search($params, $state = null, $day = null)
    {
        $query = RecordModel::find();
        
        if($state != null){
            $query = $query->andWhere(['state_id' => $state]);
        }
        if($day != null){
            $query = $query->andWhere(['day' => $day]);
        }
        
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
            'user_id' => $this->user_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'total_working_hours' => $this->total_working_hours,
            'is_verified' => $this->is_verified,
            'created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'in_time',
            $this->in_time
        ])
            ->andFilterWhere([
            'like',
            'out_time',
            $this->out_time
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);
        
        return $dataProvider;
    }
}
