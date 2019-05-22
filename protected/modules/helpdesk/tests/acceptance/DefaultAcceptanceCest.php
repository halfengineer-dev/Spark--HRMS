<?php
namespace helpdesk;

class DefaultAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {}

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/default/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

   
}
