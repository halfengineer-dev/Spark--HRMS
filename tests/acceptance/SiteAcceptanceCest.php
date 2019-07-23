<?php

class SiteAcceptanceCest
{

    public $id;

    protected $data = [];

    public function _before(AcceptanceTester $I)
    {}

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group guest
     */
    public function Homepage(AcceptanceTester $I)
    {
        $I->wantTo('frontpage works');
        $I->amOnPage('/');
        
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group guest
     */
    public function featuresWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Features');
        $I->canSeeResponseCodeIs(200);
        $I->see('Features', 'h2');
    }

    /**
     *
     * @group guest
     */
    public function pricingWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Pricing');
        $I->canSeeResponseCodeIs(200);
        $I->see('Find a plan that’s right for you..', 'h2');
        $I->click('BUY NOW');
        $I->canSeeResponseCodeIs(200);
        
    }
    
    /**
     *
     * @group guest
     */
    public function contactWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Contact Us');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group guest
     */
    public function loginWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Login');
        $I->canSeeResponseCodeIs(200);
    }
    
    /**
     *
     * @group guest
     */
    public function FooterLinkWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Terms of services');
        $I->canSeeResponseCodeIs(200);
        $I->see('Terms of services', 'h2');
        $I->click('About Us');
        $I->canSeeResponseCodeIs(200);
        $I->see('About Us', 'h2');
        $I->click('Privacy Policy');
        $I->canSeeResponseCodeIs(200);
        $I->see('Privacy Policy', 'h2');
        $I->click('Read more..');
        $I->canSeeResponseCodeIs(200);
        $I->see('About Us', 'h2');
    }
}

