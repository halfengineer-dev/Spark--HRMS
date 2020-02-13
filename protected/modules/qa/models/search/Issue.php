<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\models\search;

use app\modules\qa\models\Issue as IssueModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Issue represents the model behind the search form about `app\modules\qa\models\Issue`.
 */
class Issue extends IssueModel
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
                    'created_by_id',
                    'priority_id'
                ],
                'string'
            ],
            [
                'test_request_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->test_request_id);
                }
            ],
            [
                [
                    'title',
                    'url',
                    'frequency',
                    'description',
                    'steps_to_reproduce',
                    'created_on',
                    'test_request_id'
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
        $query = IssueModel::find()->alias('i')
            ->joinWith('createdBy as cb')
            ->joinWith('testRequest as tr');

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
            'i.type_id' => $this->type_id,
            'i.state_id' => $this->state_id,
            'i.priority_id' => $this->priority_id
        ]);

        $query->andFilterWhere([
            'like',
            'i.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'i.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'i.frequency',
            $this->frequency
        ])
            ->andFilterWhere([
            'like',
            'i.url',
            $this->url
        ])
            ->andFilterWhere([
            'like',
            'i.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'i.steps_to_reproduce',
            $this->steps_to_reproduce
        ])
            ->andFilterWhere([
            'like',
            'i.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        if (is_numeric($this->test_request_id)) {
            $query->andFilterWhere([
                'tr.id' => $this->test_request_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'tr.title',
                $this->test_request_id
            ]);
        }

        return $dataProvider;
    }
}
