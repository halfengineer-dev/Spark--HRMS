<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Warning as WarningModel;

/**
 * Warning represents the model behind the search form about `app\modules\employee\models\Warning`.
 */
class Warning extends WarningModel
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
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'employee_id',
                    'content',
                    'end_date',
                    'remark',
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
        $query = WarningModel::find()->alias('w')->joinWith('employee as emp');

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
            'w.type_id' => $this->type_id,
            'w.state_id' => $this->state_id,
            'w.created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'w.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'w.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            'w.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'w.content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'w.remark',
            $this->remark
        ])
            ->andFilterWhere([
            'like',
            'w.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->employee_id)) {
            $query->andFilterWhere([
                'emp.id' => $this->employee_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'emp.full_name',
                $this->employee_id
            ]);
        }

        return $dataProvider;
    }
}
