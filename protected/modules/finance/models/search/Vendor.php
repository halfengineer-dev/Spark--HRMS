<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\Vendor as VendorModel;

/**
 * Vendor represents the model behind the search form about `app\modules\finance\models\Vendor`.
 */
class Vendor extends VendorModel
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
                    'title',
                    'full_name',
                    'contact_no',
                    'email',
                    'description',
                    'bank_account',
                    'bank_ifsc',
                    'bank_name',
                    'created_on',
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
        $query = VendorModel::find()->alias('v')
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
            'v.state_id' => $this->state_id,
            'v.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'v.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'v.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'v.full_name',
            $this->full_name
        ])
            ->andFilterWhere([
            'like',
            'v.contact_no',
            $this->contact_no
        ])
            ->andFilterWhere([
            'like',
            'v.email',
            $this->email
        ])
            ->andFilterWhere([
            'like',
            'v.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'v.created_on',
            $this->created_on
        ])
//             ->andFilterWhere([
//             'like',
//             't.title',
//             $this->type_id
//         ])
            ->andFilterWhere([
            'like',
            'v.bank_account',
            $this->bank_account
        ])
            ->andFilterWhere([
            'like',
            'v.bank_ifsc',
            $this->bank_ifsc
        ])
            ->andFilterWhere([
            'like',
            'v.bank_name',
            $this->bank_name
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
