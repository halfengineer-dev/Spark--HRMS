<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk\models\search;

use app\modules\helpdesk\models\Ticket as TicketModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Ticket represents the model behind the search form about `app\modules\helpdesk\models\Ticket`.
 */
class Ticket extends TicketModel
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
                    'estimated_time',
                    'helpdesk_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'assign_to_id',
                    'created_by_id',
                    'priority_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'description',
                    'conclusion',
                    'planned_start_date',
                    'planned_end_date',
                    'start_date',
                    'end_date',
                    'created_on',
                    'actual_time'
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
        $query = TicketModel::find()->alias('r')
            ->joinWith('helpdesk as h')
            ->joinWith('type as t')
            ->joinWith('assignTo as at')
            ->joinWith('createdBy as m');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC,
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'r.helpdesk_id' => $this->helpdesk_id,
            'r.type_id' => $this->type_id,
            'r.state_id' => $this->state_id,
            'r.priority_id' => $this->priority_id,
            'r.estimated_time' => $this->estimated_time
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'r.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            't.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'r.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'r.planned_start_date',
            $this->planned_start_date
        ])
            ->andFilterWhere([
            'like',
            'r.planned_end_date',
            $this->planned_end_date
        ])
            ->andFilterWhere([
            'like',
            'at.full_name',
            $this->assign_to_id
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'r.actual_time',
            $this->actual_time
        ])
            ->andFilterWhere([
            'like',
            'm.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
