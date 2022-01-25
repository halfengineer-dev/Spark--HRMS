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

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\ProjectReport as ProjectReportModel;

/**
 * ProjectReport represents the model behind the search form about `app\modules\pms\models\ProjectReport`.
 */
class ProjectReport extends ProjectReportModel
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
                    'current_status_id',
                    'project_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'content',
                    'learnings',
                    'show_in_portfolio',
                    'demo_links',
                    'performance',
                    'comment',
                    'next_action',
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
        $query = ProjectReportModel::find();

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
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'current_status_id' => $this->current_status_id,
            'project_id' => $this->project_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'learnings',
            $this->learnings
        ])
            ->andFilterWhere([
            'like',
            'show_in_portfolio',
            $this->show_in_portfolio
        ])
            ->andFilterWhere([
            'like',
            'demo_links',
            $this->demo_links
        ])
            ->andFilterWhere([
            'like',
            'performance',
            $this->performance
        ])
            ->andFilterWhere([
            'like',
            'comment',
            $this->comment
        ])
            ->andFilterWhere([
            'like',
            'next_action',
            $this->next_action
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
