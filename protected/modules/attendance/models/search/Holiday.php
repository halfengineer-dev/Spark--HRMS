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
namespace app\modules\attendance\models\search;

use app\modules\attendance\models\Holiday as HolidayModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Holiday represents the model behind the search form about `app\modules\attendance\models\Holiday`.
 */
class Holiday extends HolidayModel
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
                    'day',
                    'title',
                    'is_working',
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
        $query = HolidayModel::find()->alias('h')->joinWith('createdBy as cb');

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
            'h.id' => $this->id,
            'h.state_id' => $this->state_id,
            'h.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'h.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'h.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'h.is_working',
            $this->is_working
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'h.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
