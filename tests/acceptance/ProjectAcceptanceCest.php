<?php

class ProjectAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['description'] = \Helper::faker()->text;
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
        $I->amOnPage('/project/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project/add');
        $I->seeElement('#project-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project/add');
        $I->seeElement('#project-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Project[title]', $this->data['title']);
        
        $I->fillField('Project[description]', $this->data['description']);
        
        $option = $I->grabAttributeFrom('#project-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Project[type_id]', $option);
        
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project/' . $this->id);
        $I->amGoingTo('View project details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project/update/' . $this->id);
        $I->seeElement('#project-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Project[title]', $this->data['title']);
        
        $I->fillField('Project[description]', $this->data['description']);
        
        $option = $I->grabAttributeFrom('#project-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Project[type_id]', $option);
        
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project/delete/' . $this->id);
        $I->expectTo('delete project works');
        $I->amOnPage('/project/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
