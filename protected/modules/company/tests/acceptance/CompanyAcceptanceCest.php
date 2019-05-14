<?php
namespace company ;
 
class CompanyAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			$this->data['legal_name'] = \Helper::faker()->name;
			/* $this->data['logo_file'] = \Helper::faker()->text(10); */
			/* $this->data['address'] = \Helper::faker()->text(10); */
			/* $this->data['country'] = \Helper::faker()->text(10); */
			$this->data['state_id'] = 0;
			$this->data['type_id'] = 0;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companycompany/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companycompany/add' );
			$I->seeElement ( '#company-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#company-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companycompany/add' );
			$I->seeElement ( '#company-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Company[title]',$this->data['title']);
			$I->fillField ('Company[legal_name]',$this->data['legal_name']);
			/*$I->attachFile('Company[logo_file]',''); */
			/*$I->fillField ('Company[address]',$this->data['address']); */
			/*$I->fillField ('Company[country]',$this->data['country']); */
			$I->selectOption ('Company[state_id]',$this->data['state_id']);
			$I->selectOption ('Company[type_id]',$this->data['type_id']);
			$I->click ( '#company-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#company-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companycompany/' . $this->id );
			$I->amGoingTo ( 'View company details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/companycompany/update/'. $this->id  );
			$I->seeElement ( '#company-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Company[title]',$this->data['title']);
			$I->fillField ('Company[legal_name]',$this->data['legal_name']);
			/*$I->attachFile('Company[logo_file]',''); */
			/*$I->fillField ('Company[address]',$this->data['address']); */
			/*$I->fillField ('Company[country]',$this->data['country']); */
			$I->selectOption ('Company[state_id]',$this->data['state_id']);
			$I->selectOption ('Company[type_id]',$this->data['type_id']);
			$I->click ( '#company-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#company-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/companycompany/delete/' . $this->id );
			$I->expectTo ( 'delete company works' );
			$I->amOnPage ( '/companycompany/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/companycompany/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
