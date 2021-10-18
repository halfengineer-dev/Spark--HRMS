<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Timer as TimerModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Timer represents the model behind the search form about `app\modules\pms\models\Timer`.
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
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'stopped_on',
                    'task_id',
                    'created_by_id',
                    'work_time'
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
        $query = TimerModel::find()->alias('t')
            ->joinWith('task as ta')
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
            't.state_id' => $this->state_id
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
        ])
            ->andFilterWhere([
            'like',
            'ta.title',
            $this->task_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);
        // ->andFilterWhere([
        // 'like',
        // 't.work_time',
        // $this->work_time
        // ]);

        return $dataProvider;
    }
}
