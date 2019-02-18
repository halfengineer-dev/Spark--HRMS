<?php


class TemplateAcceptanceCest

{
    public $id;
    protected $data = [ ];
    
    public function _data(){
        $this->data['title'] = \Helper::faker()->text(10);
        /* $this->data['content_file'] = \Helper::faker()->text(10); */
        /* $this->data['content'] = \Helper::faker()->text; */
        $this->data['state_id'] = 1;
        /* $this->data['type_id'] = 0; */
    }
    
    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }
    public function _after(AcceptanceTester $I) {}
    
    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/index' );
        $I->canSeeResponseCodeIs(200);
        $I->seeElement ( '.grid-view' );
        $this->_data();
    }
    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/add' );
        $I->seeElement ( '#template-form' );
        $I->amGoingTo ( 'add form without credentials' );
        $I->click ( '#template-form-submit' );
        $I->canSeeResponseCodeIs(200);
        $I->expectTo ( 'see validations errors' );
        $req = $I->grabMultiple ( '.required' );
        $count = count ( $req )-1;
        $I->seeNumberOfElements ( '.has-error', $count );
    }
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/add' );
        $I->seeElement ( '#template-form' );
        $I->amGoingTo ( 'add form with right data' );
        
        $I->fillField ('Template[title]',$this->data['title']);
        /*$I->attachFile('Template[content_file]',''); */
        /*$I->fillField ('Template[content]',$this->data['content'] ); */
        $I->selectOption ('Template[state_id]',$this->data['state_id']);
        /*$I->selectOption ('Template[type_id]',$this->data['type_id']); */
        $I->click ( '#template-form-submit' );
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement ( '#template-form' );
        $I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
        $I->seeElement ( '.table-bordered');
        $this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
    }
    
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/' . $this->id );
        $I->amGoingTo ( 'View template details' );
        $I->canSeeResponseCodeIs(200);
        $I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement ( '.table-bordered');
    }
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/update/'. $this->id  );
        $I->seeElement ( '#template-form' );
        $I->amGoingTo ( 'add form with right data' );
        
        $I->fillField ('Template[title]',$this->data['title']);
        /*$I->attachFile('Template[content_file]',''); */
        /*$I->fillField ('Template[content]',$this->data['content'] ); */
        $I->selectOption ('Template[state_id]',$this->data['state_id']);
        /*$I->selectOption ('Template[type_id]',$this->data['type_id']); */
        $I->click ( '#template-form-submit' );
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement ( '#template-form' );
        $I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
        $I->seeElement ( '.table-bordered');
    }
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage ( '/template/clone/' . $this->id );
        $I->amGoingTo ( 'check  Clone works ' );
        $I->canSeeResponseCodeIs(200);
        //$I->see ( 'title', 'h1' );
    }
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest ( '/template/delete/' . $this->id );
        $I->expectTo ( 'delete template works' );
        $I->amOnPage ( '/template/' . $this->id );
        $I->canSeeResponseCodeIs(404);
    }
    
    
 
    
    
}