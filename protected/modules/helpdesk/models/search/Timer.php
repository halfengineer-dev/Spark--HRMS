<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\helpdesk\models\Timer as TimerModel;

/**
 * Timer represents the model behind the search form about `app\modules\helpdesk\models\Timer`.
 */
class Timer extends TimerModel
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
                    'helpdesk_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                'helpdesk_id',
                'integer',
                'when' => function ($model) {
                return is_numeric($model->helpdesk_id);
                }
                ],
            [
                [
                    'created_on',
                    'stopped_on'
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
        $query = TimerModel::find()->alias("t")
        ->joinWith('tasks as ts')
        ->joinWith("createdBy as cb");
        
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
            't.helpdesk_id' => $this->helpdesk_id,
            't.type_id' => $this->type_id,
            't.state_id' => $this->state_id,
            't.created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            't.stopped_on',
            $this->stopped_on
        ]);

            if (is_numeric($this->helpdesk_id)) {
                $query->andFilterWhere([
                    't.id' => $this->helpdesk_id
                ]);
            } else {
                $query->andFilterWhere([
                    'like',
                    't.title',
                    $this->helpdesk_id
                ]);
            }
            
        return $dataProvider;
    }
}
