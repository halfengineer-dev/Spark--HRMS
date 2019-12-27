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
namespace app\modules\todo\models\search;

use app\modules\todo\models\Task as TaskModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Task represents the model behind the search form about `app\modules\todo\models\Task`.
 */
class Task extends TaskModel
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
                    'created_by_id',
                    'category_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'end_date',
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
        $query = TaskModel::find()->alias('i')->joinWith('createdBy as u')
        ->joinWith('category as c');
        if(!User::isAdmin()){
            $query->where([
                'i.created_by_id' => \Yii::$app->user->identity->id
            ]);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ],
            'pagination' => [
                'pageSize' => 20
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'i.state_id' => $this->state_id,
            'i.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'i.id',
            $this->id
        ])
        ->andFilterWhere([
            'like',
            'c.title',
            $this->category_id
        ])
            ->andFilterWhere([
            'like',
            'i.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'i.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ]);
        if (! empty($this->end_date)) {
            $query->andFilterWhere([
                'like',
                'i.end_date',
                date('Y-m-d', strtotime($this->end_date))
            ]);
        }
        return $dataProvider;
    }
}
