<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\finance\commands;

/**
 * ICICIbankApi implements the ICICI APIs
 */
class ICICIbankApi
{

    public $apikey = 'a94887ad0abb4d24b915d7932eb90663';

    // 'l7xx5b4126d3a6da4a85a7be02e6e4edf26d';
    public $ip = '136.232.161.118';

    public $params = [
        "AGGRID" => "CUST0247",
        "AGGRNAME" => "TOXSL",
        "CORPID" => "CIBNEXT",
        "USERID" => "CIBTESTING6",
        "ACCOUNTNO" => "000405001257"
    ];

    public static function log($strings)
    {
        echo $strings . PHP_EOL;
    }

    private function getBankPublicKey()
    {
        $pub_key_string = file_get_contents(__DIR__ . '/toxsl-icici/icicibank.pem');
        $pub_key_string = openssl_get_publickey($pub_key_string);
        self::log($pub_key_string);
        return $pub_key_string;
    }

    private function getCrt()
    {
        return file_get_contents(__DIR__ . '/toxsl-icici/ca.crt');
    }

    private function getPrivateKey()
    {
        $private_key = file_get_contents(__DIR__ . '/toxsl-icici/ca.key');
        $private_key = openssl_get_privatekey($private_key, "");
        self::log($private_key);
        return $private_key;
    }

    public function balanceCheck($account)
    {
        $header = [
            'apikey:' . $this->apikey,
            'Content-type:text/plain'
        ];

        $this->params['ACCOUNTNO'] = $account;

        $url = 'https://apigwuat.icicibank.com:8443/api/Corporate/CIB/v1/BalanceInquiry';
        
        $text = json_encode($this->params);
        $crypttext = '';
        self::log('text:' . $text);
        openssl_public_encrypt($text, $crypttext, $this->getBankPublicKey());
        self::log('crypttext:' . $crypttext);
        $enc = base64_encode($crypttext);
        self::log('Encoded:' . $enc);
        $final_request = json_encode($enc);
        self::log('final_request:' . $final_request);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_PORT => "8443",
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $final_request,
            CURLOPT_HTTPHEADER => $header
        ));
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        self::log('HTTP:'. $httpcode);
        self::log($response);
        self::log('Error' .$err);
        if ($httpcode == 200) {
            $private_key = $this->getPrivateKey();

            openssl_private_decrypt(base64_decode($response), $resp, $private_key);
            self::log($resp);
            return $resp;
        }
        return null;
    }

    private function encryptData($source)
    {
        $pub_key_string = $this->getCrt();
        $pub_key = openssl_get_publickey($pub_key_string);
        openssl_public_encrypt($source, $crypttext, $pub_key_string);
        /* this simply passes the string contents of pub_key_string back to be decoded */
        return (base64_encode($crypttext));
    }

    public function decryptData($source)
    {
        $res = openssl_get_privatekey($this->getPrivateKey(), "");
        openssl_private_decrypt(base64_decode($source), $newsource, $res); // newsource is output after decryption
        return $newsource;
    }
}