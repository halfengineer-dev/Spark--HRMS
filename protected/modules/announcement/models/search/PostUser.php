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
namespace app\modules\announcement\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\announcement\models\PostUser as PostUserModel;

/**
 * PostUser represents the model behind the search form about `app\modules\announcement\models\PostUser`.
 */
class PostUser extends PostUserModel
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
                    'type_id',
                ],
                'integer'
            ],
            [
                [
                    'announcement_id',
                    'user_id',
                    'department_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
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
        $query = PostUserModel::find()->alias('p')
        ->joinWith('announcement as a')
        ->joinWith('user as u')
        ->joinWith('department as d')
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
            'p.state_id' => $this->state_id,
            'p.type_id' => $this->type_id,
        ]);

        $query->andFilterWhere([
            'like',
            'p.id',
            $this->id
        ])->andFilterWhere([
            'like',
            'p.created_on',
            $this->created_on
        ])->andFilterWhere([
            'like',
            'a.title',
            $this->announcement_id
        ])->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])->andFilterWhere([
            'like',
            'd.title',
            $this->department_id
        ])->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
