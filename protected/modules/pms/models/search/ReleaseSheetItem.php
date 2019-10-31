<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\ReleaseSheetItem as ReleaseSheetItemModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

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
                    'platform_id',
                    'type_id',
                    'state_id',
                    'release_sheet_id'
                ],
                'integer'
            ],
            [
                [
                    'release_date',
                    'created_by_id'
                ],
                'safe'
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
                    'comment'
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
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'r.type_id' => $this->type_id,
            'r.state_id' => $this->state_id,
            'r.release_sheet_id' => $this->release_sheet_id
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'r.release_date',
            $this->release_date
        ])
            ->andFilterWhere([
            'like',
            'cb.created_by_id',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'r.comment',
            $this->comment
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
