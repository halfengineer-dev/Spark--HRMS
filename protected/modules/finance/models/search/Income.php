<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\Income as IncomeModel;

/**
 * Income represents the model behind the search form about `app\modules\finance\models\Income`.
 */
class Income extends IncomeModel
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
                    'amount',
                    'state_id',
                    'company_id',
                    'currency_id'
                ],
                'integer'
            ],
            [
                [

                    'type_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'day',
                    'description',
                    'created_on'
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
        $query = IncomeModel::find()->alias('i')
            ->joinWith('type as t')
            ->joinWith('createdBy as cb');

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
            'i.amount' => $this->amount,
            'i.state_id' => $this->state_id,
            'i.company_id' => $this->company_id,
            'i.currency_id' => $this->currency_id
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
            'i.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'i.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'i.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
