<?php
namespace company;

use AcceptanceTester;

class CompanyAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['legal_name'] = \Helper::faker()->name;
        /* $this->data['logo_file'] = \Helper::faker()->text(10); */
        /* $this->data['address'] = \Helper::faker()->text(10); */
        /* $this->data['country'] = \Helper::faker()->text(10); */
        $this->data['state_id'] = 1;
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
        $I->amOnPage('/company/company/index');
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
        $I->amOnPage('/company/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#company-form-submit');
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
        $I->amOnPage('/company/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        $I->fillField('Company[title]', $this->data['title']);
        $I->fillField('Company[legal_name]', $this->data['legal_name']);
        $I->selectOption('Company[state_id]', $this->data['state_id']);
        $I->selectOption('Company[type_id]', $this->data['type_id']);
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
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
        $I->amOnPage('/company/' . $this->id . '/' . $this->data['title']);
        $I->amGoingTo('View company details');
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
        $I->amOnPage('/company/company/update/' . $this->id);
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Company[title]', $this->data['title']);
        $I->fillField('Company[legal_name]', $this->data['legal_name']);
        /* $I->attachFile('Company[logo_file]',''); */
        /* $I->fillField ('Company[address]',$this->data['address']); */
        /* $I->fillField ('Company[country]',$this->data['country']); */
        $I->selectOption('Company[state_id]', $this->data['state_id']);
        $I->selectOption('Company[type_id]', $this->data['type_id']);
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/company/company/delete/2');
        $I->expectTo('delete company works');
        $I->amOnPage('/company/company/2');
        $I->canSeeResponseCodeIs(404);
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/company/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
