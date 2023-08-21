<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\models\search;

use app\models\LoginHistory as LoginHistoryModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * LoginHistory represents the model behind the search form about `app\models\LoginHistory`.
 */
class LoginHistory extends LoginHistoryModel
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
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'user_ip',
                    'user_id',
                    'user_agent',
                    'failer_reason',
                    'code',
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
        $query = LoginHistoryModel::find()->alias('lh')->joinWith('user as u');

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
            'lh.id' => $this->id,
            'lh.state_id' => $this->state_id,
            'lh.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'lh.user_ip',
            $this->user_ip
        ])
            ->andFilterWhere([
            'like',
            'lh.user_agent',
            $this->user_agent
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'lh.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
