<?php

class FeedAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        /* $this->data['content'] = \Helper::faker()->text; */
        $this->data['model_type'] = \Helper::faker()->text(10);
        $this->data['model_id'] = 1;
        /* $this->data['project_id'] = 1; */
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
        $I->amOnPage('/feed/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }
}
