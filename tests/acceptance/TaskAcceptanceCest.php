<?php

class TaskAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->name;
        $this->data['description'] = \Helper::faker()->text;
        $this->data['start_date'] = Helper::faker()->date('d-m-Y', 'now');
        $this->data['end_date'] = Helper::faker()->date('d-m-Y', 'now');
        $this->data['estimated_time'] = Helper::faker()->time('h:i');
        $this->data['type_id'] = 0;
        $this->data['project_id'] = 1;
        $this->data['platform_id'] = 1;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/task/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
       /*  $I->amOnPage('/task/add');
        $I->seeElement('#task-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#task-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count); */
    }

    
    public function AddPlatformWorksWithData(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-platform/add');
        $I->seeElement('#project-platform-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectplatform-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectPlatform[project_id]', $option);
        
        $I->fillField('ProjectPlatform[repo_url]', $this->data['repo_url']);
        
        $I->click('#project-platform-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-platform-form'); */
    }
    
    public function AddWorksWithData(AcceptanceTester $I)
    {
        /* $I->amOnPage('/task/add');
        $I->seeElement('#task-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Task[title]', $this->data['title']);
        $I->fillField('Task[description]', $this->data['description']);
        
        $option = $I->grabAttributeFrom('#task-project_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#task-platform_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[platform_id]', $option);
        
        $I->fillField('Task[priority_id]', $this->data['priority_id']);
        
        $I->fillField('Task[start_date]', $this->data['start_date']);
        $I->fillField('Task[end_date]', $this->data['end_date']);
        
        $option = $I->grabAttributeFrom('#task-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[type_id]', $option);
        
        $option = $I->grabAttributeFrom('#task-priority_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[priority_id]', $option);
        
        $I->fillField('Task[estimated_time]', $this->data['estimated_time']);
        
        $I->click('#task-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#task-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/'); */
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/task/' . $this->id);
        $I->amGoingTo('View task details');
        $I->canSeeResponseCodeIs(200); */
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/task/update/' . $this->id);
        $I->seeElement('#task-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Task[title]', $this->data['title']);
        $I->fillField('Task[description]', $this->data['description']);
        
        $option = $I->grabAttributeFrom('#task-project_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#task-platform_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[platform_id]', $option);
        
        $I->fillField('Task[priority_id]', $this->data['priority_id']);
        
        $I->fillField('Task[start_date]', $this->data['start_date']);
        $I->fillField('Task[end_date]', $this->data['end_date']);
        
        $option = $I->grabAttributeFrom('#task-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[type_id]', $option);
        
        $option = $I->grabAttributeFrom('#task-priority_id > option:nth-child(2)', 'value');
        $I->selectOption('Task[priority_id]', $option);
        
        $I->fillField('Task[estimated_time]', $this->data['estimated_time']);
        $I->click('#task-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#task-form'); */
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        /* $I->sendAjaxPostRequest('/task/delete/' . $this->id);
        $I->expectTo('delete task works');
        $I->amOnPage('/task/' . $this->id);
        $I->canSeeResponseCodeIs(404); */
    }
}
