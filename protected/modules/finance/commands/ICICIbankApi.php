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
use app\components\helpers\TStringHelper;

/**
 * ICICIbankApi implements the ICICI APIs
 */
class ICICIbankApi extends Component
{

    public $dryRun = false;

    public $modeUAT = 0;

    public $apikey = [
        '7VDKzPgZsuZ5R3isOaJ084rI7JCVV29c',//'a9803f761bd34b8d877350561fac4a75', // prod
        'a94887ad0abb4d24b915d7932eb90663' // UAT
    ];

    // public $endpoint = 'https://api.icicibank.com:8443';
    //public $endpoint = 'https://apibankingone.icicibank.com';
    public $endpoint = 'https://apibankingone.icici.bank.in';
    

    public $header;

    public $default_params = [
        "AGGRID" => "CUST0247"
        // "AGGRNAME" => "TOXSL"
    ];

    public $params = [];

    public $last_call = [];

    public function init()
    {
        parent::init();

        if (YII_ENV == 'dev') {
            $this->modeUAT = 1;
        }

        $this->params = array_merge($this->default_params, $this->params);

        self::log('mode:' . $this->modeUAT ? 'UAT' : 'PROD');

        if ($this->modeUAT) {
            $this->params["AGGRID"] = "CUST0247";
            $this->params['URN'] = 'URN';           
            $this->endpoint = 'https://apibankingonesandbox.icicibank.in';
            $this->params["USERID"] = "CIBTESTING2";
            $this->params["CORPID"] = "CIBNEXT";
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
        echo $strings . PHP_EOL;
    }

    private function getBankPublicKey()
    {
        $file = ($this->modeUAT == 1) ? 'prod-icicibank.pem' : 'uat-icicibank.pem';
        $pub_key_string = file_get_contents(__DIR__ . '/toxsl-icici/' . $file);
        $pub_key_string = openssl_get_publickey($pub_key_string);
        // self::log('icicibank Key :' . $pub_key_string);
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
        // self::log($private_key);
        return $private_key;
    }

    public function transaction($params)
    {
        if (! empty($params)) {
            $this->params = array_merge($this->params, $params);
        }
        if ($this->modeUAT) {
            $this->params['IFSC'] = 'ICIC0000011';
            $this->params['DEBITACC'] = '000405001257';
            $this->params['CREDITACC'] = '000405002777';
        }
        if (! $this->modeUAT) {
            if (TStringHelper::startsWith($this->params['IFSC'], 'ICIC')) {
                $this->params['IFSC'] = 'ICIC0000011';
                $this->params['TXNTYPE'] = 'TPA';
            }
            $this->params["AGGRNAME"] = "TOXSL";
        }

        return $this->call('/api/Corporate/CIB/v1/Transaction');
    }

    public function transactionStatus($params)
    {
        if (! empty($params)) {
            $this->params = array_merge($this->params, $params);
        }
        // if (! $this->modeUAT) {
        unset($this->params["AGGRNAME"]);
        // }

        return $this->call('/api/Corporate/CIB/v1/TransactionInquiry');
    }

    public function balanceCheck()
    {
        if (! $this->modeUAT) {
            unset($this->params["AGGRNAME"]);
        }
        // $this->call('/api/Corporate/CIB/v1/Registration');
        // $this->call('/api/Corporate/CIB/v1/RegistrationStatus');
        return $this->call('/api/Corporate/CIB/v1/BalanceInquiry');
    }

    public function statementCheck($params = [])
    {
        if (! empty($params)) {
            $this->params = array_merge($this->params, $params);
        }

        if (! isset($this->params['FROMDATE'])) {
            $this->params['FROMDATE'] = date('d-m-Y', strtotime('-7 days'));
        }
        if (! isset($this->params['TODATE'])) {
            $this->params['TODATE'] = date('d-m-Y');
        }

        $response = $this->call('/api/Corporate/CIB/v1/AccountStatement', true);
        return $this->statementData2($response);
    }

    public function call($api, $raw = false)
    {
        $url = $this->endpoint . $api;
        self::log('url:' . $url);
        self::log('header:' . VarDumper::dump($this->header));
        self::log('header:' . VarDumper::dump($this->params));
        $text = json_encode($this->params);
        $crypttext = '';
        // self::log('text:' . $text);
        openssl_public_encrypt($text, $crypttext, $this->getBankPublicKey());
        // self::log('crypttext:' . $crypttext);
        $enc = base64_encode($crypttext);
        // self::log('Encoded:' . $enc);
        $final_request = json_encode($enc);
        // self::log('final_request:' . $final_request);
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $final_request,
            CURLOPT_HTTPHEADER => $this->header
        ]);
        $this->last_call['api'] = [
            'url' => $url,
            'params' => $text
        ];

        if ($this->dryRun) {
            return null;
        }
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        self::log('HTTP:' . $httpcode);
        self::log($response);
        self::log('Error' . $err);

        $this->last_call['http_code'] = $httpcode;

        if ($httpcode == 200) {
            if ($raw) {
                return $response;
            }
            $private_key = $this->getPrivateKey();
            $resp = '';
            openssl_private_decrypt(base64_decode($response), $resp, $private_key);
            self::log($resp);
            $out = json_decode($resp, 1);

            $this->last_call['response'] = $out;

            return $out;
        }
        return null;
    }

    public function isHttpOk()
    {
        return $this->last_call['http_code'] == 200;
    }

    public function isSuceess()
    {
        return $this->last_call['response']['RESPONSE'] == 'SUCCESS' && $this->last_call['response']['STATUS'] == 'SUCCESS';
    }

    public function isPending()
    {
        return $this->last_call['response']['RESPONSE'] == 'FAILURE' || $this->last_call['response']['STATUS'] == 'PENDING';
    }

    public function isFailure()
    {
        return $this->last_call['response']['RESPONSE'] == 'FAILURE' && $this->last_call['response']['STATUS'] == 'FAILURE';
    }

    private function statementData2($response)
    {
        self::log('response:' . $response);
        $resp = json_decode($response);
        $data = base64_decode($resp->encryptedData);
        $iv = substr($data, 0, 16);
        $key = $this->decryptData($resp->encryptedKey);
        $data = openssl_decrypt($data, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);
        $response = substr($data, 16);
        // self::log('response out :' . $response);
        $response = json_decode($response);
        var_dump($response);
        return $response;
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