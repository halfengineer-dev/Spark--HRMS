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
use app\modules\pms\models\ReleaseSheetItem as ReleaseSheetItemModel;

/**
 * ReleaseSheetItem represents the model behind the search form about `app\modules\pms\models\ReleaseSheetItem`.
 */
class ReleaseSheetItem extends ReleaseSheetItemModel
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
                    'milestone_id',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                'project_id',
                'integer',
                'when' => function ($model) {
                    return is_numeric($model->project_id);
                }
            ],
            [
                [
                    'description',
                    'comment',
                    'release_date',
                    'client_date',
                    'project_id',
                    'platform_id',
                    'created_by_id',
                    'status'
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
        $query = ReleaseSheetItemModel::find()->alias('r')
            ->joinWith('createdBy as cb')
            ->joinWith('project as p');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'release_date' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'r.milestone_id' => $this->milestone_id,
            'r.type_id' => $this->type_id,
            'r.state_id' => $this->state_id,
            'r.platform_id' => $this->platform_id
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'r.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'r.comment',
            $this->comment
        ])
            ->andFilterWhere([
            'like',
            'r.release_date',
            $this->release_date
        ])
            ->andFilterWhere([
            'like',
            'r.client_date',
            $this->client_date
        ])
            ->andFilterWhere([
            'like',
            'p.state_id',
            $this->status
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
        $query->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);
        return $dataProvider;
    }
}
