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
                    'created_on'
                ],
                'integer'
            ],
            [
                [
                    'helpdesk_id',
                    'type_id',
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
    public function search($params, $user_id = null)
    {
        $query = TicketModel::find()->alias('r')
            ->joinWith('helpdesk as h')
            ->joinWith('type as t')
            ->joinWith('assignTo as at')
            ->joinWith('createdBy as m')
            ->where([
            '!=',
            'r.state_id',
            Ticket::STATE_FIXED
        ]);

        if ($user_id != null) {
            $query->andWhere([
                'r.created_by_id' => $user_id
            ]);
        }
        if (empty($this->helpdesk_id) && ! \Yii::$app->user->identity->hasRank("100000")) {
            $query->andWhere([
                'or',
                [
                    'r.assign_to_id' => \Yii::$app->user->id
                ],
                [
                    'r.created_by_id' => \Yii::$app->user->id
                ]
            ]);
        }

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
            'h.title',
            $this->helpdesk_id
        ])
            ->andFilterWhere([
            'like',
            'r.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'r.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'r.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'r.start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            'r.end_date',
            $this->end_date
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
