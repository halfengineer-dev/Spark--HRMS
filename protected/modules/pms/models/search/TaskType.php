<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\TaskType as TaskTypeModel;

/**
 * TaskType represents the model behind the search form about `app\modules\pms\models\TaskType`.
 */
class TaskType extends TaskTypeModel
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
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                     'created_by_id'
                ],  
                'string'
            ],
            [
                [
                    'title',
                    'description'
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
        $query = TaskTypeModel::find()->alias('t')->joinWith('createdBy as cb');
        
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
            't.type_id' => $this->type_id,
            't.state_id' => $this->state_id
        ]);
        
        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            't.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);
        
        return $dataProvider;
    }
}
