<?php

class ProjectMilestoneAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['amount'] = \Helper::faker()->randomNumber();
        $this->data['description'] = \Helper::faker()->text;
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
        $this->data['project_id'] = 1;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-milestone/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    
}
