<?php
namespace pms;

use AcceptanceTester;

class ClientAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['name'] = \Helper::faker()->name;
        $this->data['email'] = \Helper::faker()->email;
        $this->data['phone'] = \Helper::faker()->text(10);
        /* $this->data['alternate_email'] = \Helper::faker()->text(10); */
        /* $this->data['company_name'] = \Helper::faker()->name; */
        /* $this->data['skype_id'] = 1; */
        $this->data['address'] = \Helper::faker()->text(10);
        /* $this->data['country'] = \Helper::faker()->text(10); */
        $this->data['state_id'] = 1;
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
        $I->amOnPage('/pms/client/index');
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
        $I->amOnPage('/pms/client/add');
        $I->seeElement('#client-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#client-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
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
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/client/add');
        $I->seeElement('#client-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Client[name]', $this->data['name']);
        $I->fillField('Client[email]', $this->data['email']);
        $I->fillField('Client[phone]', $this->data['phone']);
        /* $I->fillField ('Client[alternate_email]',$this->data['alternate_email']); */
        /* $I->fillField ('Client[company_name]',$this->data['company_name']); */
        /* $I->fillField ('Client[skype_id]',$this->data['skype_id']); */
        $I->fillField('Client[address]', $this->data['address']);
        /* $I->fillField ('Client[country]',$this->data['country']); */
        $I->selectOption('Client[state_id]', $this->data['state_id']);
        $I->selectOption('Client[company_id]', $this->data['company_id']);
        $I->click('#client-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#client-form');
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
        $I->amOnPage('/pms/client/' . $this->id);
        $I->amGoingTo('View client details');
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
        $I->amOnPage('/pms/client/update/' . $this->id);
        $I->seeElement('#client-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Client[name]', $this->data['name']);
        $I->fillField('Client[email]', $this->data['email']);
        $I->fillField('Client[phone]', $this->data['phone']);
        /* $I->fillField ('Client[alternate_email]',$this->data['alternate_email']); */
        /* $I->fillField ('Client[company_name]',$this->data['company_name']); */
        /* $I->fillField ('Client[skype_id]',$this->data['skype_id']); */
        $I->fillField('Client[address]', $this->data['address']);
        /* $I->fillField ('Client[country]',$this->data['country']); */
        $I->selectOption('Client[state_id]', $this->data['state_id']);
        $I->selectOption('Client[company_id]', $this->data['company_id']);
        $I->click('#client-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#client-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/pms/client/delete/' . $this->id);
        $I->expectTo('delete client works');
        $I->amOnPage('/pms/client/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    /**
     *
     * @group admin
     */
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/client/clone/' . $this->id);
        $I->amGoingTo('check  Clone works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms/client/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
