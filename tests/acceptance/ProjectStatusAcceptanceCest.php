<?php

class ProjectStatusAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['date'] = Helper::faker()->date('d-m-Y', 'now');
        $this->data['release_info'] = \Helper::faker()->text;
        $this->data['work_done'] = \Helper::faker()->text;
        $this->data['work_time'] = Helper::faker()->time('H:i', 'now');
        $this->data['project_id'] = 1;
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
        $I->amOnPage('/project-status/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

}
