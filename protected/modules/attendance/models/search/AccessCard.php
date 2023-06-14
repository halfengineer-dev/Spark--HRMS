<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use app\modules\attendance\models\AccessCard as AccessCardModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AccessCard represents the model behind the search form about `app\modules\attendance\models\AccessCard`.
 */
class AccessCard extends AccessCardModel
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
                    'issue_card'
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
                    'card_id',
                    'issue_date',
                    'valid_till',
                    'created_on',
                    'user_id'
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
        $query = AccessCardModel::find()->alias("a")
            ->joinWith('user as u')
            ->joinWith('createUser as cu');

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
            'a.state_id' => $this->state_id,
            'a.issue_card' => $this->issue_card,
            'a.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'a.card_id',
            $this->card_id
        ])
            ->andFilterWhere([
            'like',
            'a.issue_date',
            $this->issue_date
        ])
            ->andFilterWhere([
            'like',
            'a.valid_till',
            $this->valid_till
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'cu.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'a.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
