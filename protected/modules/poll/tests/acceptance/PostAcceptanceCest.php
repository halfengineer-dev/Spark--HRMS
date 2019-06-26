<?php
namespace poll;

use AcceptanceTester;

class PostAcceptanceCest
{
    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['question'] = \Helper::faker()->text(10);
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['option_1'] = \Helper::faker()->text(10);
        $this->data['option_2'] = \Helper::faker()->text(10);
        /* $this->data['option_3'] = \Helper::faker()->text(10); */
        /* $this->data['option_4'] = \Helper::faker()->text(10); */
        /* $this->data['option_5'] = \Helper::faker()->text(10); */
        $this->data['state_id'] = 1;
        // $this->data['type_id'] = 0;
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
        $I->amOnPage('/poll/post/index');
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
        $I->amOnPage('/poll/post/add');
        $I->seeElement('#post-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#post-form-submit');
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
    public function AddPollType(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/type/add');
        $I->seeElement('#type-form');
        $I->amGoingTo('add form with data');
        
        $I->fillField('Type[title]', $this->data['title']);
        $I->selectOption('Type[state_id]', $this->data['state_id']);
        $I->click('#type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#type-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->data['type_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/add');
        $I->seeElement('#post-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Post[question]', $this->data['question']);
        $I->fillField('Post[option_1]', $this->data['option_1']);
        $I->fillField('Post[option_2]', $this->data['option_2']);
        /* $I->fillField ('Post[option_3]',$this->data['option_3']); */
        /* $I->fillField ('Post[option_4]',$this->data['option_4']); */
        /* $I->fillField ('Post[option_5]',$this->data['option_5']); */
        $I->selectOption('Post[state_id]', $this->data['state_id']);
        $I->selectOption('Post[type_id]', $this->data['type_id']);
        $I->click('#post-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#post-form');
        $I->see(array_key_exists('question', $this->data) ? $this->data['question'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     *@group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/' . $this->id . '/' . $this->data['question']);
        $I->amGoingTo('View post details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('question', $this->data) ? $this->data['question'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     *@group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/update/' . $this->id);
        $I->seeElement('#post-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Post[question]', $this->data['question']);
        $I->fillField('Post[option_1]', $this->data['option_1']);
        $I->fillField('Post[option_2]', $this->data['option_2']);
        /* $I->fillField ('Post[option_3]',$this->data['option_3']); */
        /* $I->fillField ('Post[option_4]',$this->data['option_4']); */
        /* $I->fillField ('Post[option_5]',$this->data['option_5']); */
        $I->selectOption('Post[state_id]', $this->data['state_id']);
        $I->selectOption('Post[type_id]', $this->data['type_id']);
        $I->click('#post-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#post-form');
        $I->see(array_key_exists('question', $this->data) ? $this->data['question'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }


    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/poll/post/delete/' . $this->id . '/' . $this->data['question']);
        $I->expectTo('delete post works');
        $I->amOnPage('/poll/' . $this->id . '/' . $this->data['question']);
        $I->canSeeResponseCodeIs(404);
    }

    /**
     *
     *@group admin
     */
    public function AssignWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/assign/' . $this->id);
        $I->amGoingTo('check  Assign works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     *@group admin
     */
    public function ResponseWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/response/add/' . $this->id);
        $I->amGoingTo('check  Assign works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     *@group admin
     */
    public function ExportWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/export/' . $this->id . '?export=1');
        $I->amGoingTo('check  Export works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     *@group admin
     */
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/clone/' . $this->id);
        $I->amGoingTo('check  Clone works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/poll/post/clear');
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
