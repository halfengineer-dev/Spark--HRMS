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

use app\modules\travel\models\Accomodation as AccomodationModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Accomodation represents the model behind the search form about `app\modules\travel\models\Accomodation`.
 */
class Accomodation extends AccomodationModel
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
                    'address',
                    'check_in',
                    'check_out',
                    'confirmation_no',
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
        $query = AccomodationModel::find();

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
            'address',
            $this->address
        ])
            ->andFilterWhere([
            'like',
            'check_in',
            $this->check_in
        ])
            ->andFilterWhere([
            'like',
            'check_out',
            $this->check_out
        ])
            ->andFilterWhere([
            'like',
            'confirmation_no',
            $this->confirmation_no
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
