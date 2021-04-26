<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use app\modules\employee\models\Skill as SkillModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Skill represents the model behind the search form about `app\modules\employee\models\Skill`.
 */
class Skill extends SkillModel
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
                    'employee_id',
                    'level_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'skill_id',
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
        $query = SkillModel::find()->alias('s')
            ->joinWith('createdBy as cb')
            ->joinWith('skill as sk');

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
            's.employee_id' => $this->employee_id,
            's.level_id' => $this->level_id
        ]);

        $query->andFilterWhere([
            'like',
            's.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'sk.title',
            $this->skill_id
        ])
            ->andFilterWhere([
            'like',
            's.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
