<?php

class SiteAcceptanceCest
{

    public function _before(AcceptanceTester $I)
    {}

    public function _after(AcceptanceTester $I)
    {}

    // tests
    public function Homepage(AcceptanceTester $I)
    {
        $I->wantTo('frontpage works');
        $I->amOnPage('/');
        $I->see('', 'h1');
    }

    public function AboutWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/aboutus');
        $I->wantTo(' About page works');
        $I->see('About', 'h2');
    }

    public function FeaturesWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/features');
        $I->wantTo('Feature page works');
        $I->see('All The Features That Work For You', 'h2');
    }
    
    public function PrivacyPolicyWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/privacy');
        $I->wantTo(' Privacy Policy page works');
        $I->canSeeResponseCodeIs(200);
        $I->see('Privacy Policy', 'h2');
    }
    
    public function TermsOfServicesWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/terms');
        $I->wantTo('Terms & Conditions page works');
        $I->canSeeResponseCodeIs(200);
        $I->see('Terms Of Services', 'h2');
    }
    
    public function BlogWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/blog');
        $I->wantTo('Blog page works');
        $I->canSeeResponseCodeIs(200);
        $I->see('Blog', 'h1');
    }

    public function PricingWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pricing');
        $I->wantTo(' Pricing page works');
        $I->see('Find a plan that’s right for you..', 'h2');
    }

    public function contactPageWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/contactus');
        $I->wantTo('Contact page works');
        $I->see('Get in touch', 'h2');
    }

    
    public function sitemap(AcceptanceTester $I)
    {
        $I->amOnPage('/sitemap.xml');
        $I->wantTo('sitemap page works');
        $I->canSeeResponseCodeIs(200);
    }
    
    public function robot(AcceptanceTester $I)
    {
        $I->amOnPage('/robots.txt');
        $I->wantTo('robots page works');
        $I->canSeeResponseCodeIs(200);
        
    }
    
    
    
    public function contactFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/contactus');
        $I->seeElement('#contact-form');
        $I->amGoingTo('submit contact form without credentials');
        $I->click('submit-button');
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    
    public function contactFormCanBeSubmitted(AcceptanceTester $I)
    {
        $I->amOnPage('/contactus');
        $I->seeElement('#contact-form');
        $I->amGoingTo('submit contact form with correct data');
        $this->name = Helper::randomName();
        $this->email = Helper::randomMail();
        $I->fillField('ContactForm[name]', $this->name);
        $I->fillField('ContactForm[email]', $this->email);
        $I->fillField('ContactForm[subject]', $this->name);
        $I->fillField('ContactForm[body]', $this->name);
        $I->click('submit-button');
    } 
        
    } 


