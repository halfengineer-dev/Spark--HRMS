<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\training\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\training\models\Feedback as FeedbackModel;

/**
 * Feedback represents the model behind the search form about `app\modules\training\models\Feedback`.
 */
class Feedback extends FeedbackModel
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
                    'knowledge',
                    'content',
                    'communication',
                    'confidence',
                    'state_id',
                   
                ],
                'integer'
            ],
            [
                [
                    'comment',
                    'created_on',
                    'training_id',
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
        $query = FeedbackModel::find()->alias('p')->joinWith('createdBy as c')->joinWith('training as t');
        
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
            'p.knowledge' => $this->knowledge,
            'p.content' => $this->content,
            'p.communication' => $this->communication,
            'p.confidence' => $this->confidence,
            'p.state_id' => $this->state_id,
           
           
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
            't.title',
            $this->training_id
        ])
            ->andFilterWhere([
            'like',
            'p.comment',
            $this->comment
        ])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
