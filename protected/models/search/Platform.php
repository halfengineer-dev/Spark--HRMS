<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\Platform as PlatformModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Platform represents the model behind the search form about `app\models\Platform`.
 */
class Platform extends PlatformModel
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
                    'state_id',
                    'type_id'
                
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'title',
                    'description',
                    'created_on',
                    'updated_on'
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
        $query = PlatformModel::find()->alias('t')->joinWith('createdBy as c');
        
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
            't.id' => $this->id,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id,
            't.created_on' => $this->created_on,
            't.updated_on' => $this->updated_on,
        ]);
        
        $query->andFilterWhere([
            'like',
            't.title',
            $this->title
        ])->andFilterWhere([
            'like',
            't.description',
            $this->description
        ])->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);
        
        return $dataProvider;
    }
}
