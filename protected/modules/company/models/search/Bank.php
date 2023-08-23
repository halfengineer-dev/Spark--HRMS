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
namespace app\modules\company\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\company\models\Bank as BankModel;

/**
 * Bank represents the model behind the search form about `app\modules\company\models\Bank`.
 */
class Bank extends BankModel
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
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'company_id',
                    'debit_account_no',
                    'swift_code',
                    'ifsc_code',
                    'bank_key',
                    'bank_name',
                    'iban',
                    'address',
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
        $query = BankModel::find()->alias('b')->joinwith('company as c');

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
            'b.type_id' => $this->type_id,
            'b.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'b.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'b.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'b.iban',
            $this->iban
        ])
            ->andFilterWhere([
            'like',
            'b.debit_account_no',
            $this->debit_account_no
        ])
            ->andFilterWhere([
            'like',
            'b.bank_key',
            $this->bank_key
        ])
            ->andFilterWhere([
            'like',
            'b.bank_name',
            $this->bank_name
        ])
            ->andFilterWhere([
            'like',
            'c.legal_name',
            $this->company_id
        ]);

        return $dataProvider;
    }
}
