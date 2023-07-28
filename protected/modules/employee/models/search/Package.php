<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Package as PackageModel;

/**
 * Package represents the model behind the search form about `app\modules\employee\models\Package`.
 */
class Package extends PackageModel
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
                    'ctc',
                    'basic',
                    'in_hand',
                    'hra',
                    'others',
                    'conveyance_allowance',
                    'medical',
                    'gross',
                    'pf',
                    'esi',
                    'employer_pf',
                    'employer_esi',
                    'loyalty_bonus',
                    'tds',
                    'insurance',
                    'designation_id',
                    'pt',
                    'gratuity',
                    'stipend',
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
                [
                    'created_on',
                    'employee_id'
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
        $query = PackageModel::find()->alias('p')
            ->joinWith('employee as emp')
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
            // 'p.ctc' => $this->ctc,
            'p.basic' => $this->basic,
            // 'p.in_hand' => $this->in_hand,
            'p.hra' => $this->hra,
            'p.others' => $this->others,
            'p.conveyance_allowance' => $this->conveyance_allowance,
            'p.medical' => $this->medical,
            'p.gross' => $this->gross,
            'p.pf' => $this->pf,
            'p.esi' => $this->esi,
            'p.employer_pf' => $this->employer_pf,
            'p.designation_id' => $this->designation_id,
            'p.employer_esi' => $this->employer_esi,
            'p.loyalty_bonus' => $this->loyalty_bonus,
            'p.tds' => $this->tds,
            'p.insurance' => $this->insurance,
            'p.pt' => $this->pt,
            'p.gratuity' => $this->gratuity,
            'p.stipend' => $this->stipend,
            'p.state_id' => $this->state_id,
            'p.type_id' => $this->type_id
        ]);
        $query->andFilterCompare('p.ctc', $this->ctc);
        $query->andFilterCompare('p.in_hand', $this->in_hand);

        $query->andFilterWhere([
            'like',
            'p.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'p.created_on',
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
