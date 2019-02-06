<?php

class UserAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['full_name'] = \Helper::faker()->name;
        $this->data['email'] = \Helper::faker()->email;
        $this->data['role_id'] = 1;
        $this->data['state_id'] = 0;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/user/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

   
}
