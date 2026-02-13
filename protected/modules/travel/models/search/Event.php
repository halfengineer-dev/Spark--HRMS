<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\travel\models\search;

use app\modules\travel\models\Event as EventModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Event represents the model behind the search form about `app\modules\travel\models\Event`.
 */
class Event extends EventModel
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
                    'file',
                    'request_id',
                    'route_id',
                    'currency_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'start_time',
                    'end_time',
                    'confirmation_no',
                    'purpose',
                    'conclusion',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'charges',
                    'extra_charges'
                ],
                'number'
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
        $query = EventModel::find();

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
            'charges' => $this->charges,
            'extra_charges' => $this->extra_charges,
            'file' => $this->file,
            'request_id' => $this->request_id,
            'route_id' => $this->route_id,
            'currency_id' => $this->currency_id,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'start_time',
            $this->start_time
        ])
            ->andFilterWhere([
            'like',
            'end_time',
            $this->end_time
        ])
            ->andFilterWhere([
            'like',
            'confirmation_no',
            $this->confirmation_no
        ])
            ->andFilterWhere([
            'like',
            'purpose',
            $this->purpose
        ])
            ->andFilterWhere([
            'like',
            'conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'updated_on',
            $this->updated_on
        ]);

        return $dataProvider;
    }
}
