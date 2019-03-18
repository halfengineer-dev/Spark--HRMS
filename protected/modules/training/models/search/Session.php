<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\training\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\training\models\Session as SessionModel;

/**
 * Session represents the model behind the search form about `app\modules\training\models\Session`.
 */
class Session extends SessionModel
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
                    'room_id',
                  
                    'state_id',
                    'type_id',
                    
                    
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'agenda',
                    'date',
                    'notes',
                    'created_on',
                    'created_by_id',
                    'trainer_id',
                    'department_id',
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
        $query = SessionModel::find()->alias('p')->joinWith('createdBy as c')->joinWith('trainer as t')->joinWith('department as d');
        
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
            'p.room_id' => $this->room_id,
           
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
            'p.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'p.agenda',
            $this->agenda
        ])
            ->andFilterWhere([
            'like',
            'p.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'p.notes',
            $this->notes
        ])
        ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ])
        ->andFilterWhere([
            'like',
            't.full_name',
            $this->trainer_id
        ])
        ->andFilterWhere([
            'like',
            'd.title',
            $this->department_id
        ])
            ->andFilterWhere([
            'like',
            'p.created_on',
            $this->created_on
        ]);
        
        return $dataProvider;
    }
}
