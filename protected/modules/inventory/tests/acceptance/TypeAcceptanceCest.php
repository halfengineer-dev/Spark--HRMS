<?php
namespace inventory;

use AcceptanceTester;
use Helper;

class TypeAcceptanceCest
{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['state_id'] = 1;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group admin
     */
    
    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/inventory/type/index');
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
        $I->amOnPage('/inventory/type/add');
        $I->seeElement('#type-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req) - 1;
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/inventory/type/add');
        $I->seeElement('#type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Type[title]', $this->data['title']);
        $I->selectOption('Type[state_id]', $this->data['state_id']);
        $I->click('#type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#type-form');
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
        $I->amOnPage('/inventory/type/view/' . $this->id);
        $I->amGoingTo('View type details');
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
        $I->amOnPage('/inventory/type/update/' . $this->id);
        $I->seeElement('#type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Type[title]', $this->data['title']);
        $I->selectOption('Type[state_id]', $this->data['state_id']);
        $I->click('#type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#type-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }
    
    /**
     *
     * @group admin
     */
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/inventory/type/clone/' . $this->id);
        $I->amGoingTo('check  Clone works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
    
    /**
     *
     * @group admin
     */
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/inventory/type/delete/' . $this->id);
        $I->expectTo('delete type works');
        $I->amOnPage('/inventory/type/view/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    /**
     *
     * @group admin
     */
    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/inventory/type/clear');
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
