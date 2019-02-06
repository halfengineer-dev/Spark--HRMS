<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Feed as FeedModel;

/**
 * Feed represents the model behind the search form about `app\models\Feed`.
 */
class Feed extends FeedModel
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
                    'model_id',
                    'project_id',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'content',
                    'model_type',
                    'created_on',
                    'updated_on',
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
        $query = FeedModel::find()->alias('f')->joinWith('createdBy as u');
        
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
            'f.id' => $this->id,
            'f.model_id' => $this->model_id,
            'f.project_id' => $this->project_id,
            'f.state_id' => $this->state_id,
            'f.type_id' => $this->type_id,
            'f.created_on' => $this->created_on,
            'f.updated_on' => $this->updated_on
        ]);
        
        $query->andFilterWhere([
            'like',
            'f.content',
            $this->content
        ])->andFilterWhere([
            'like',
            'f.model_type',
            $this->model_type
        ])->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ]);
        
        return $dataProvider;
    }
}
