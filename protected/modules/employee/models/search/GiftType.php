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
namespace app\modules\employee\models\search;

use app\modules\employee\models\GiftType as GiftTypeModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * GiftType represents the model behind the search form about `app\modules\employee\models\GiftType`.
 */
class GiftType extends GiftTypeModel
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
                    'image',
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
        $query = GiftTypeModel::find()->alias('gt')->joinWith('createdBy as u');
        ;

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
            'gt.type_id' => $this->type_id,
            'gt.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'gt.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'gt.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'gt.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'gt.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->created_by_id)) {
            $query->andFilterWhere([
                'u.id' => $this->created_by_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->created_by_id
            ]);
        }

        return $dataProvider;
    }
}
