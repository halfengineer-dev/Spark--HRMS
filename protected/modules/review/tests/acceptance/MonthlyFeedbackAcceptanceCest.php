<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace review;

use AcceptanceTester;

class MonthlyFeedbackAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        /* $this->data['skill'] = \Helper::faker()->text(10); */
        /* $this->data['hardwork'] = \Helper::faker()->text(10); */
        /* $this->data['performance'] = \Helper::faker()->text(10); */
        $this->data['overall_rating'] = \Helper::faker()->text(10);
        /* $this->data['comment'] = \Helper::faker()->text; */
        $this->data['user_id'] = 1;
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
        $this->data['department_id'] = 1;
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
        $I->amOnPage('/review/monthly-feedback/index');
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
        $I->amOnPage('/review/monthly-feedback/add');
        $I->seeElement('#monthly-feedback-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#monthly-feedback-form-submit');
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
        $I->amOnPage('/review/monthly-feedback/add');
        $I->seeElement('#monthly-feedback-form');
        $I->amGoingTo('add form with right data');
        
        /* $I->fillField ('MonthlyFeedback[skill]',$this->data['skill']); */
        /* $I->fillField ('MonthlyFeedback[hardwork]',$this->data['hardwork']); */
        /* $I->fillField ('MonthlyFeedback[performance]',$this->data['performance']); */
        $I->fillField('MonthlyFeedback[overall_rating]', 7);
        /* $I->fillField ('MonthlyFeedback[comment]',$this->data['comment'] ); */
        $I->selectOption('MonthlyFeedback[user_id]', $this->data['user_id']);
        $I->selectOption('MonthlyFeedback[state_id]', $this->data['state_id']);
        // $I->selectOption ('MonthlyFeedback[type_id]',$this->data['type_id']);
        $I->selectOption('MonthlyFeedback[department_id]', $this->data['department_id']);
        $I->click('#monthly-feedback-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#monthly-feedback-form');
        // $I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/monthly-feedback/view/' . $this->id);
        $I->amGoingTo('View monthly-feedback details');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/monthly-feedback/update/' . $this->id);
        $I->seeElement('#monthly-feedback-form');
        $I->amGoingTo('add form with right data');
        
        /* $I->fillField ('MonthlyFeedback[skill]',$this->data['skill']); */
        /* $I->fillField ('MonthlyFeedback[hardwork]',$this->data['hardwork']); */
        /* $I->fillField ('MonthlyFeedback[performance]',$this->data['performance']); */
        $I->fillField('MonthlyFeedback[overall_rating]', 7);
        /* $I->fillField ('MonthlyFeedback[comment]',$this->data['comment'] ); */
        $I->selectOption('MonthlyFeedback[user_id]', $this->data['user_id']);
        $I->selectOption('MonthlyFeedback[state_id]', $this->data['state_id']);
        // $I->selectOption ('MonthlyFeedback[type_id]',$this->data['type_id']);
        $I->selectOption('MonthlyFeedback[department_id]', $this->data['department_id']);
        $I->click('#monthly-feedback-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#monthly-feedback-form');
        // $I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/review/monthly-feedback/delete/' . $this->id);
        $I->expectTo('delete monthly-feedback works');
        $I->amOnPage('/review/monthly-feedback/view/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    /**
     *
     * @group admin
     */
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/monthly-feedback/clone/' . $this->id);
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
        $I->amOnPage('/review/monthly-feedback/clear/' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
