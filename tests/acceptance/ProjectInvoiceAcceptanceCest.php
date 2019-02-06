<?php

class ProjectInvoiceAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['project_id'] = 1;
        $this->data['amount'] = \Helper::faker()->numberBetween(0, 9);
        $this->data['currency_id'] = 1;
        $this->data['gst'] = \Helper::faker()->numberBetween(0, 9);
        $this->data['invoiced_on'] = Helper::faker()->date('d-m-Y', 'now');
        $this->data['paid_on'] = Helper::faker()->date('d-m-Y', 'now');
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-invoice/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }


}
