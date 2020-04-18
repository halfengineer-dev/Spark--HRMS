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

use yii\base\Component;
use yii\helpers\VarDumper;

/**
 * ICICIbankApi implements the ICICI APIs
 */
class ICICIbankApi extends Component
{

    public $modeUAT = 0;

    public $apikey = [
        'a9803f761bd34b8d877350561fac4a75',
        'a94887ad0abb4d24b915d7932eb90663'
    ];

    public $ip = '136.232.161.118';

    public $endpoint = 'https://apigwuat.icicibank.com:8443';

    public $header;

    public $bank;

    public $params = [
        "AGGRID" => "CUST0247",
        "CORPID" => "CIBNEXT",
        "USERID" => "SHIVPANJ",
        "ACCOUNTNO" => "000405001257"
    ];

    public function init()
    {
        parent::init();

        if (empty($this->bank)) {
            throw new \Exception();
        }
        if ($this->modeUAT) {
            $this->params["AGGRID"] = "AGGRID";
            $this->params['URN'] = 'URN';
        } else {
            $this->params['URN'] = 'URN' . substr($this->bank->bank_key, 0, 5);
            $this->params['CORPID'] = $this->bank->bank_key;
            $this->params['ACCOUNTNO'] = $this->bank->debit_account_no;
            $this->endpoint = 'https://api.icicibank.com:8443';
        }

        if (empty($this->header)) {
            $this->header = [
                'apikey:' . $this->apikey[$this->modeUAT],
                'Content-type:text/plain'
            ];
        }
    }

    public static function log($strings)
    {
        //echo $strings . PHP_EOL;
    }

    private function getBankPublicKey()
    {
        $file = ($this->modeUAT == 1) ? 'icicibank.pem' : 'api-icicibank-com.pem';
        $pub_key_string = file_get_contents(__DIR__ . '/toxsl-icici/' . $file);
        $pub_key_string = openssl_get_publickey($pub_key_string);
        self::log('icicibank Key :' . $pub_key_string);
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

    public function balanceCheck()
    {
        // $this->check('/api/Corporate/CIB/v1/Registration');
        // $this->check('/api/Corporate/CIB/v1/RegistrationStatus');
        return $this->check('/api/Corporate/CIB/v1/BalanceInquiry');
    }

    public function check($api)
    {
        $url = $this->endpoint . $api;
        self::log('url:' . $url);
        self::log('header:' . VarDumper::dump($this->header));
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
            CURLOPT_HTTPHEADER => $this->header
        ));
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        self::log('HTTP:' . $httpcode);
        self::log($response);
        self::log('Error' . $err);

        if ($httpcode == 200) {
            $private_key = $this->getPrivateKey();
            $resp = '';
            openssl_private_decrypt(base64_decode($response), $resp, $private_key);
            self::log($resp);
            return json_decode($resp, 1);
        }
        return null;
    }

    public function statementCheck()
    {
        $url = $this->endpoint . '/api/Corporate/CIB/v1/AccountStatement';
        self::log('url:' . $url);
        self::log('header:' . VarDumper::dump($this->header));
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
            CURLOPT_HTTPHEADER => $this->header
        ));
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        self::log('HTTP:' . $httpcode);
        self::log($response);
        self::log('Error' . $err);

        if ($httpcode == 200) {
            // $private_key = $this->getPrivateKey();
            // $responseDecoded = base64_decode($response);
            // self::log('responseDecoded:' . $responseDecoded);
            // openssl_private_decrypt($responseDecoded, $respStatement, $private_key);
            // self::log('respStatement:' . $respStatement);
            return $this->statementData($response);
        }
        return null;
    }

    private function statementData($respStatement)
    {
        self::log('statementData:' . $respStatement);
        $resp = json_decode($respStatement);
        var_dump($resp);
        $data = base64_decode($resp->encryptedData);
        self::log('data:' . $data);
        $iv = substr($data, 0, 16);
        self::log('iv:' . $iv);
        $key = $this->decryptData($resp->encryptedKey);
        self::log('key:' . $key);
        if (16 !== strlen($key)) {
            // Error
            $key = hash('MD5', $key, true);
        }
        
        $data = openssl_decrypt($data, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
        if (empty($data)) {
            return null;
        }
        self::log('openssl_decrypt data:' . $data);
        $padding = ord($data[strlen($data) - 1]);

        $response = substr($data, 0, - $padding);
        self::log('response:' . $response);
        $response = substr($response, 16);
        self::log('response:' . $response);

        return json_decode($response);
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