<?php

class MessageAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['project_id'] = 1;
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 1;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/message/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/message/add');
        $I->seeElement('#message-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#message-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }
    public function AddProjectType(AcceptanceTester $I)
    {
        $I->amOnPage('/project-type/add');
        $I->seeElement('#project-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectType[title]', $this->data['title']);
        
        $I->click('#project-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-type-form');
    }
    public function AddProject(AcceptanceTester $I)
    {
        $I->amOnPage('/project/add');
        $I->seeElement('#project-form');
        $I->amGoingTo('add form with right data');
        $I->fillField('Project[title]', $this->data['title']);
        $I->selectOption('Project[type_id]', $this->data['type_id']);
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
    }
    
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/message/add');
        $I->seeElement('#message-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#message-project_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#message-state_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#message-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[type_id]', $option);
        
        $I->click('#message-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#message-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/message/' . $this->id);
        $I->amGoingTo('View message details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/message/update/' . $this->id);
        $I->seeElement('#message-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#message-project_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#message-state_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#message-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Message[type_id]', $option);
        
        $I->click('#message-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#message-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/message/delete/' . $this->id);
        $I->expectTo('delete message works');
        $I->amOnPage('/message/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

}
