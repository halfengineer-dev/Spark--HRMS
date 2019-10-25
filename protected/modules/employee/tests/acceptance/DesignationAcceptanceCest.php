<?php
namespace employee;

use AcceptanceTester;

class DesignationAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
    }

    public function _before(AcceptanceTester $I)
    {
        \Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group admin
     */
    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    /**
     *
     * @group admin
     */
    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/add');
        $I->seeElement('#designation-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#designation-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/add');
        $I->seeElement('#designation-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Designation[title]', $this->data['title']);
        $I->selectOption('Designation[state_id]', $this->data['state_id']);
        $I->selectOption('Designation[type_id]', $this->data['type_id']);
        $I->click('#designation-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#designation-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/view/' . $this->id);
        $I->amGoingTo('View designation details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/update/' . $this->id);
        $I->seeElement('#designation-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Designation[title]', $this->data['title']);
        $I->selectOption('Designation[state_id]', $this->data['state_id']);
        $I->selectOption('Designation[type_id]', $this->data['type_id']);
        $I->click('#designation-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#designation-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/employee/designation/delete/' . $this->id);
        $I->expectTo('delete designation works');
        $I->amOnPage('/employee/designation/view/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/clone/' . $this->id);
        $I->amGoingTo('check  Clone works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     * @group admin
     */
    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/designation/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
