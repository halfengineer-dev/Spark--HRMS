<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\company\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\company\models\Identity as IdentityModel;

/**
 * Identity represents the model behind the search form about `app\modules\company\models\Identity`.
 */
class Identity extends IdentityModel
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
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'registration_no',
                    'registration_date',
                    'pan',
                    'gst',
                    'pf_no',
                    'esi',
                    'domain',
                    'website',
                    'created_on',
                    'content'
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
        $query = IdentityModel::find();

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
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'registration_no',
            $this->registration_no
        ])
            ->andFilterWhere([
            'like',
            'registration_date',
            $this->registration_date
        ])
            ->andFilterWhere([
            'like',
            'pan',
            $this->pan
        ])
            ->andFilterWhere([
            'like',
            'gst',
            $this->gst
        ])
            ->andFilterWhere([
            'like',
            'pf_no',
            $this->pf_no
        ])
            ->andFilterWhere([
            'like',
            'esi',
            $this->esi
        ])
            ->andFilterWhere([
            'like',
            'domain',
            $this->domain
        ])
            ->andFilterWhere([
            'like',
            'website',
            $this->website
        ])
            ->andFilterWhere([
            'like',
            'content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
