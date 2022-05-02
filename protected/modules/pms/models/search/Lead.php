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
namespace app\modules\pms\models\search;

use app\modules\pms\models\Lead as LeadModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Lead represents the model behind the search form about `app\modules\pms\models\Lead`.
 */
class Lead extends LeadModel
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
                    'description',
                    'created_on',
                    'client_id',
                    'company_id',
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
        $query = LeadModel::find()->alias('l')->joinWith([
            'client as c',
            'company as cm',
            'createdBy as u'
        ]);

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
            'l.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'l.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'l.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'l.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->client_id
        ])
            ->andFilterWhere([
            'like',
            'cm.title',
            $this->company_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'l.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
