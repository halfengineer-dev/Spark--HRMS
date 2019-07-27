<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\ProjectPlatform as ProjectPlatformModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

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
                    'type_id',
                    'project_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'repo_url',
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
        $query = ProjectPlatformModel::find()->alias("pl")
            ->joinWith("createdBy as cb")
            ->joinWith("project as p");

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) /* && $this->validate() */
        )) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'pl.type_id' => $this->type_id,
            'pl.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'pl.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'pl.repo_url',
            $this->repo_url
        ])
        ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'pl.created_on',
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
