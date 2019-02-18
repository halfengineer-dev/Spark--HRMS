<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 */
class OfferLetterAcceptanceCest

{

    public $id = null;

    public $template_id = null;

    public $resume_id = null;

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/offer-letter/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
    }

    public function AddResume(AcceptanceTester $I)
    {
        $I->amOnPage('/resume/add');
        $I->seeElement('#resume-form');
        $I->amGoingTo('add form with right data');
        
        $this->name = Helper::randomName();
        $I->fillField('#resume-full_name', $this->name);
        $this->email = Helper::randomMail();
        $I->fillField('#resume-email', $this->email);
        $I->fillField('#resume-mobile_number', '1234567890');
        $I->selectOption('#resume-gender', '0');
        $I->selectOption('#resume-position_type_id', '0');
        $I->selectOption('#resume-state_id', '0');
        $I->click('resume-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#resume-form');
        $I->see($this->name, 'h1');
        $I->seeElement('.table.table-bordered');
        $this->resume_id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function AddTemplate(AcceptanceTester $I)
    {
        $I->amOnPage('/template/add');
        $I->amGoingTo('add template form with correct data');
        $I->expectTo('see template details');
        $I->seeElement('#template-form');
        $I->fillField('#template-title', 'title');
        $I->fillField('#template-content', 'content');
        $I->selectOption('#template-state_id', 1);
        $I->selectOption('#template-type_id', 0);
        $I->click('template-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#template-form');
        $this->template_id = $I->grabFromCurrentUrl('/(\d+)$/');
        echo $this->template_id;
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/offer-letter/add/' . $this->resume_id);
        $I->seeElement('#offer-letter-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('OfferLetter[full_name]', $this->name);
        $I->fillField('OfferLetter[designation]', 'Test string');
        $option = $I->grabAttributeFrom('#offerletter-type_id > option:nth-child(2)', 'value');
        $I->selectOption('OfferLetter[type_id]', $option);
        $option = $I->grabAttributeFrom('#offerletter-state_id > option:nth-child(3)', 'value');
        $I->selectOption('OfferLetter[state_id]', $option);
        $I->fillField('OfferLetter[salary]', '20000');
        $I->fillField('OfferLetter[offer_date]', date('Y-m-d H:i:s'));
        $I->fillField('OfferLetter[joining_date]', date('Y-m-d H:i:s'));
        $I->fillField('OfferLetter[accepted_date]', date('Y-m-d H:i:s'));
        $I->click('#offer-letter-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#offer-letter-form');
        $I->see($this->name, 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/offer-letter/' . $this->id);
        $I->amGoingTo('View offer-letter details');
        $I->canSeeResponseCodeIs(200);
        $I->see($this->name, 'h1');
        $I->seeElement('.table-bordered');
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/offer-letter/update/' . $this->id);
        $I->seeElement('#offer-letter-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('OfferLetter[full_name]', $this->name);
        $I->fillField('OfferLetter[designation]', 'Test string');
        $option = $I->grabAttributeFrom('#offerletter-type_id > option:nth-child(2)', 'value');
        $I->selectOption('OfferLetter[type_id]', $option);
        $option = $I->grabAttributeFrom('#offerletter-state_id > option:nth-child(3)', 'value');
        $I->selectOption('OfferLetter[state_id]', $option);
        $I->fillField('OfferLetter[salary]', '20000');
        $I->fillField('OfferLetter[offer_date]', date('Y-m-d H:i:s'));
        $I->fillField('OfferLetter[joining_date]', date('Y-m-d H:i:s'));
        $I->fillField('OfferLetter[accepted_date]', date('Y-m-d H:i:s'));
        $I->click('#offer-letter-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#offer-letter-form');
        $I->see($this->name, 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/offer-letter/delete/' . $this->id);
        $I->expectTo('delete offer-letter works');
        $I->amOnPage('/offer-letter/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}


