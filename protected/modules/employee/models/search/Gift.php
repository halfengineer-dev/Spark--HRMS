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

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Gift as GiftModel;

/**
 * Gift represents the model behind the search form about `app\modules\employee\models\Gift`.
 */
class Gift extends GiftModel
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
                    'date',
                    'created_on',
                    'employee_id',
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
        $query = GiftModel::find()->alias('g')
            ->joinWith('employee as emp')
            ->joinWith('createdBy as u');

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
            'g.type_id' => $this->type_id,
            'g.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'g.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'g.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'g.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'g.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'g.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->employee_id)) {
            $query->andFilterWhere([
                'emp.id' => $this->employee_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'emp.full_name',
                $this->employee_id
            ]);
        }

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
