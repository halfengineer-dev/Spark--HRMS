<?php

class Helper
{
    private static $_faker = null;
    public static $email = 'admin@toxsltech.com';
    public static $password = 'admin@123';
    
    public static function login(AcceptanceTester $I)
    {
        $I->amOnPage('/user/login');
        $I->seeElement('#login-form');
        $I->amGoingTo('submit login form with right credentials');
        $I->fillField('#loginform-username', self::$email);
        $I->fillField('#loginform-password', self::$password);
        $I->click('login-button');
        $I->dontseeElement('#login-form');
    }
    
    public static function faker()
    {
        if (self::$_faker == null)
            self::$_faker = Faker\Factory::create('en-in');
            return self::$_faker;
    }
    
    public static function randomName()
    {
        {
            $char = "abcdefghijklmnopqrstuvwxyz";
            $ulen = mt_rand(5, 10);
            
            $a = "";
            for ($i = 1; $i <= $ulen; $i ++) {
                $a .= substr($char, mt_rand(0, strlen($char)), 1);
            }
            
            return ucfirst($a);
        }
    }
    
    public static function randomMail()
    {
        {
            $char = "0123456789abcdefghijklmnopqrstuvwxyz";
            $ulen = mt_rand(5, 10);
            
            $a = "";
            for ($i = 1; $i <= $ulen; $i ++) {
                $a .= substr($char, mt_rand(0, strlen($char)), 1);
            }
            
            $a .= "@test.in";
            return $a;
        }
    }
}

