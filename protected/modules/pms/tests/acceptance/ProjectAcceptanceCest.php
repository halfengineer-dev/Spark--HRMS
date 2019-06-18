<?php
namespace pms;

use AcceptanceTester;

class ProjectAcceptanceCesta

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['email'] = \Helper::faker()->email;
        $this->data['name'] = \Helper::faker()->name;
        $this->data['full_name'] = \Helper::faker()->name;
        /* $this->data['description'] = \Helper::faker()->text; */
        // $this->data['client_id'] = 1;
        /* $this->data['is_public'] = \Helper::faker()->text(10); */
        /* $this->data['is_archived'] = \Helper::faker()->boolean; */
        /* $this->data['planned_start_date'] = 2019-05-13 23:30:15; */
        /* $this->data['planned_end_date'] = 2019-05-13 23:30:15; */
        /* $this->data['conclusion'] = \Helper::faker()->text; */
        /* $this->data['type_id'] = 0; */
        $this->data['state_id'] = 0;
        // $this->data['company_id'] = 'Toxsl';
        /* $this->data['progress_id'] = 1; */
        /* $this->data['avg_rate'] = \Helper::faker()->text(10); */
        /* $this->data['total_time'] = \Helper::faker()->text(10); */
        /* $this->data['lead_id'] = 1; */
        /* $this->data['old_project_id'] = 1; */
        // $this->data['manager_id'] = 3;
        $this->data['type_id'] = 1;
    }

    public function _before(AcceptanceTester $I)
    {
        \Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     *@group admin
     */
    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    /**
     *
     *@group admin
     */
    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/add');
        $I->seeElement('#project-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req) - 1;
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     *@group admin
     */
    public function AddManager(AcceptanceTester $I)
    {
        $I->amOnPage('/user/add');
        $I->seeElement('#user-form');
        $I->amGoingTo('add manager');
        $I->fillField('User[full_name]', $this->data['full_name']);
        $I->fillField('User[email]', $this->data['email']);
        $I->selectOption('User[role_id]', 3);
        $I->selectOption('User[state_id]', 1);
        $I->click('#user-form-submit');
        $I->dontseeElement('#user-form');
        $this->data['manager_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function AddCompany(AcceptanceTester $I)
    {
        $I->amOnPage('/company/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add company');
        $I->fillField('Company[title]', \Helper::faker()->text(10));
        $I->fillField('Company[legal_name]', \Helper::faker()->text(10));
        $I->selectOption('Company[state_id]', 1);
        $I->selectOption('Company[type_id]', 0);
        $I->click('#company-form-submit');
        $I->dontseeElement('#company-form');
        $this->data['company_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function AddClient(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/client/add');
        $I->seeElement('#client-form');
        $I->amGoingTo('add client');
        $I->fillField('Client[name]', $this->data['name']);
        $I->fillField('Client[email]', \Helper::faker()->email);
        $I->fillField('Client[phone]', "1234567890");
        $I->fillField('Client[address]', \Helper::faker()->text(15));
        $I->selectOption('Client[state_id]', 1);
        $I->selectOption('Client[company_id]', $this->data['company_id']);
        $I->click('#client-form-submit');
        $I->dontseeElement('#client-form');
        $this->data['client_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/add');
        $I->seeElement('#project-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Project[title]', $this->data['title']);
        /* $I->fillField ('Project[description]',$this->data['description'] ); */
        $I->selectOption('Project[client_id]', $this->data['client_id']);
        /* $I->fillField ('Project[is_public]',$this->data['is_public']); */
        /* $I->fillField ('Project[is_archived]',$this->data['is_archived']); */
        /* $I->fillField ('Project[planned_start_date]',$this->data['planned_start_date']); */
        /* $I->fillField ('Project[planned_end_date]',$this->data['planned_end_date']); */
        /* $I->fillField ('Project[conclusion]',$this->data['conclusion'] ); */
        /* $I->selectOption ('Project[type_id]',$this->data['type_id']); */
        $I->selectOption('Project[state_id]', $this->data['state_id']);
        $I->selectOption('Project[type_id]', $this->data['type_id']);
        $I->selectOption('Project[company_id]', $this->data['company_id']);
        /* $I->fillField ('Project[progress_id]',$this->data['progress_id']); */
        /* $I->fillField ('Project[avg_rate]',$this->data['avg_rate']); */
        /* $I->fillField ('Project[total_time]',$this->data['total_time']); */
        /* $I->fillField ('Project[lead_id]',$this->data['lead_id']); */
        /* $I->fillField ('Project[old_project_id]',$this->data['old_project_id']); */
        $I->selectOption('Project[manager_id]', $this->data['manager_id']);
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/view/' . $this->id);
        $I->amGoingTo('View project details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     *@group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/update/' . $this->id);
        $I->seeElement('#project-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Project[title]', $this->data['title']);
        /* $I->fillField ('Project[description]',$this->data['description'] ); */
        $I->selectOption('Project[client_id]', $this->data['client_id']);
        /* $I->fillField ('Project[is_public]',$this->data['is_public']); */
        /* $I->fillField ('Project[is_archived]',$this->data['is_archived']); */
        /* $I->fillField ('Project[planned_start_date]',$this->data['planned_start_date']); */
        /* $I->fillField ('Project[planned_end_date]',$this->data['planned_end_date']); */
        /* $I->fillField ('Project[conclusion]',$this->data['conclusion'] ); */
        /* $I->selectOption ('Project[type_id]',$this->data['type_id']); */
        $I->selectOption('Project[state_id]', $this->data['state_id']);
        $I->selectOption('Project[type_id]', $this->data['type_id']);
        $I->selectOption('Project[company_id]', $this->data['company_id']);
        /* $I->fillField ('Project[progress_id]',$this->data['progress_id']); */
        /* $I->fillField ('Project[avg_rate]',$this->data['avg_rate']); */
        /* $I->fillField ('Project[total_time]',$this->data['total_time']); */
        /* $I->fillField ('Project[lead_id]',$this->data['lead_id']); */
        /* $I->fillField ('Project[old_project_id]',$this->data['old_project_id']); */
        $I->selectOption('Project[manager_id]', $this->data['manager_id']);
        $I->click('#project-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     *@group admin
     */
    public function CloseAllWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/close-all/' . $this->id);
        $I->amGoingTo('check  CloseAll works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function ArchivedWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/view/' . $this->id . '/archived');
        $I->amGoingTo('check  Archived works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     *@group admin
     */
    public function CalendarWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/calendar/' . $this->id);
        $I->amGoingTo('check  Calendar works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function TasksWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/tasks' . $this->id);
        $I->amGoingTo('check  Tasks works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function AssignWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/assign' . $this->id);
        $I->amGoingTo('check  Assign works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function TeamWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/team' . $this->id);
        $I->amGoingTo('check  Team works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     *@group admin
     */
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/pms/project/delete/' . $this->id);
        $I->expectTo('delete project works');
        $I->amOnPage('/pms/project/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/project/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function SearchWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pmsproject/search' . $this->id);
        $I->amGoingTo('check  Search works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
