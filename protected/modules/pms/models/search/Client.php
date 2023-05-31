<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Client as ClientModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Client represents the model behind the search form about `app\modules\pms\models\Client`.
 */
class Client extends ClientModel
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
                    // 'total_paid',
                    'phone'
                ],
                'integer'
            ],
            [
                [
                    'total_paid',
                    'company_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'name',
                    'email',
                    'alternate_email',
                    'company_name',
                    'skype_id',
                    'address',
                    'country',
                    'created_on',
                    'rating_id'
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
        $query = ClientModel::find()->alias('c')
            ->joinWith('company as cm')
            ->joinWith('createdBy as cb');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'state_id' => SORT_ASC
                ]
            ]
        ]);
        $query->andFilterWhere([
            't.company_id' => \Yii::$app->user->company
        ]);
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'c.state_id' => $this->state_id,
            'c.rating_id' => $this->rating_id
        ]);

        $query->andFilterCompare('c.total_paid', $this->total_paid);
        $query->andFilterWhere([
            'like',
            'c.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->name
        ])
        ->andFilterWhere([
            'like',
            'c.company_name',
            $this->company_name
        ])
            ->andFilterWhere([
            'like',
            'c.email',
            $this->email
        ])
            ->andFilterWhere([
            'like',
            'c.phone',
            $this->phone
        ])
            ->andFilterWhere([
            'like',
            'c.alternate_email',
            $this->alternate_email
        ])
            ->andFilterWhere([
            'like',
            'c.skype_id',
            $this->skype_id
        ])
            ->andFilterWhere([
            'like',
            'c.address',
            $this->address
        ])
            ->andFilterWhere([
            'like',
            'c.country',
            $this->country
        ])
            ->andFilterWhere([
            'like',
            'c.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
