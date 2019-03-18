<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\training\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\training\models\Attendee as AttendeeModel;

/**
 * Attendee represents the model behind the search form about `app\modules\training\models\Attendee`.
 */
class Attendee extends AttendeeModel
{

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                   
                  
                    'state_id',
                    'type_id',
                    
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'session_id',
                    'user_id',
                    'created_by_id'
                ],
                'safe'
            ]
        ];
    }

    /**
     *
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
        $query = AttendeeModel::find()->alias('p')->joinWith('createdBy as c')->joinWith('session as s')->joinWith('user as u');
        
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
            
         
            'p.state_id' => $this->state_id,
            'p.type_id' => $this->type_id,
          
        ]);
        
        $query->andFilterWhere([
            'like',
            'p.id',
            $this->id
        ])
        ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ])
        ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
        ->andFilterWhere([
            'like',
            's.title',
            $this->session_id
        ])
        ->andFilterWhere([
            'like',
            'p.created_on',
            $this->created_on
        ]);
        
        return $dataProvider;
    }
}
