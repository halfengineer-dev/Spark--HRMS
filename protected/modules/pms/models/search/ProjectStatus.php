<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\ProjectStatus as ProjectStatusModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProjectStatus represents the model behind the search form about `app\modules\pms\models\ProjectStatus`.
 */
class ProjectStatus extends ProjectStatusModel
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
                    'work_time',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'created_by_id'
                ],
                'string'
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
                    'date',
                    'release_info',
                    'work_done',
                    'work_pending',
                    'rate',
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
        $query = ProjectStatusModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('createdBy as c');

        if (\Yii::$app->user->identity->hasRank(100000)) {}
        elseif (\Yii::$app->user->identity->hasRank(10000) && \Yii::$app->user->identity->type_id != '5') {
            $query->andWhere([
                'not in',
                'c.type_id',
                ['5','6']
            ]);
        } elseif (\Yii::$app->user->identity->hasRank(1000)) {
            $query->andWhere([
                'c.type_id' => \Yii::$app->user->identity->type_id
            ]);
        } else {
            $query->andWhere([
                't.created_by_id' => \Yii::$app->user->id
            ]);
        }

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
            't.work_time' => $this->work_time,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            't.release_info',
            $this->release_info
        ])
            ->andFilterWhere([
            'like',
            't.work_done',
            $this->work_done
        ])
            ->andFilterWhere([
            'like',
            't.work_pending',
            $this->work_pending
        ])
            ->andFilterWhere([
            'like',
            't.rate',
            $this->rate
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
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
        $query->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
