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

use app\modules\pms\models\Meeting as MeetingModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Meeting represents the model behind the search form about `app\modules\pms\models\Meeting`.
 */
class Meeting extends MeetingModel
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
                    'room_id',
                    'priority_id',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'created_by_id',
                    'project_id',
                    'description',
                    'date',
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
        $query = MeetingModel::find()->alias('m')
            ->joinWith('project as p')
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
            'm.room_id' => $this->room_id,
            'm.priority_id' => $this->priority_id,
            'm.state_id' => $this->state_id,
            'm.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'm.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'm.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'm.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'm.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'm.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->project_id)) {
            $query->andFilterWhere([
                'p.id' => $this->project_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.title',
                $this->project_id
            ]);
        }

        return $dataProvider;
    }
}
