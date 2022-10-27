<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use yii\web\CacheSession;
use yii\web\Cookie;

class TCachedSession extends CacheSession
{
    public function init()
    {
        $cookiePath = '/';
        $path = \Yii::$app->request->baseUrl;
        if (! empty($path)) {
            $cookiePath = $path;
        }

        $this->setCookieParams([
            'httponly' => true,
            'path' => $cookiePath,
            'sameSite' => Cookie::SAME_SITE_LAX
        ]);
        $this->name = '_session_' . \Yii::$app->id;

        parent::init();
    }
}