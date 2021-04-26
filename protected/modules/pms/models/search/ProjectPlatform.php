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
use app\modules\pms\models\ProjectPlatform as ProjectPlatformModel;

/**
 * ProjectPlatform represents the model behind the search form about `app\modules\pms\models\ProjectPlatform`.
 */
class ProjectPlatform extends ProjectPlatformModel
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
                    'project_id',
                    'git_node_id',
                    'git_project_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'repo_url',
                    'created_on',
                    'type_id',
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
        $query = ProjectPlatformModel::find()->alias('p')
            ->joinWith('type as t')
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
            'p.project_id' => $this->project_id,
            'p.git_node_id' => $this->git_node_id,
            'p.git_project_id' => $this->git_project_id,
            'p.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'p.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'p.repo_url',
            $this->repo_url
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'p.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
