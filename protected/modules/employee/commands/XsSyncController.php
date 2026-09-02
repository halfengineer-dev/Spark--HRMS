<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */

namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\models\User;
use app\modules\employee\models\SettingsForm;
use Exception;
use yii\helpers\Console;
use yii\httpclient\Client;

/**
 * Sync existing users (add / update) to the XS remote server.
 *
 * Credentials (xs_url, xs_key) are read from the employee module settings
 * (stored in the Variable model with module = 'employee'), with fallback
 * to environment variables XS_URL and TOKEN.
 *
 * Usage:
 *   php console.php employee-xs-sync/users             – sync ALL non-deleted users
 *   php console.php employee-xs-sync/users --state=1  – sync only active (state 1)
 */
class XsSyncController extends TConsoleController
{
    /**
     * Send an authenticated request to the XS server.
     *
     * @param string $endpoint  e.g. '/api/employee/add'
     * @param array  $data      POST body (JSON)
     * @param string $method    HTTP verb
     * @return true|string  true on success, error string on failure
     */
    private function apiRequest(string $endpoint, array $data = [], string $method = 'POST')
    {
        $settingsForm = new SettingsForm();

        $xsUrl = $settingsForm->xs_url;
        if (empty($xsUrl) && \Yii::$app->has('xsHelperUser')) {
            $xsUrl = \Yii::$app->xsHelperUser->server_endpoint;
        }

        $xsKey = $settingsForm->xs_key;
        if (empty($xsKey) && \Yii::$app->has('xsHelperUser')) {
            $xsKey = \Yii::$app->xsHelperUser->server_key;
        }

        $url = rtrim($xsUrl, '/') . $endpoint;

        self::log("Sending Request to {$url} with method {$method}");

        $client  = new Client();
        $request = $client->createRequest()
            ->setMethod($method)
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl($url)
            ->setOptions(['timeout' => 60, 'connectTimeout' => 20]);

        if ($xsKey) {
            $request->headers->set('Authorization', 'Bearer ' . $xsKey);
        }

        if (! empty($data)) {
            $request->setData($data);
        }

        try {
            $response = $request->send();
            $content  = $response->getContent();

            if ($response->isOk) {
                self::log("Response Status: " . $response->getStatusCode() . " content: " . $content);
                return true;
            }

            self::error("Response Error: " . $response->getStatusCode() . " content: " . $content);
            return $content;
        } catch (Exception $e) {
            self::error('apiRequest failed [' . $endpoint . ']: ' . $e->getMessage());
            return $e->getMessage();
        }
    }



    /**
     * Sync all users to XS (add or update).
     *
     * @param int|null $state       Optional state_id filter (e.g. 10 = active).
     * @return int  Exit code (0 = success)
     */
    public function actionUsers($state = null)
    {
        $query = User::find()->alias('u');

        if ($state !== null) {
            $query->andWhere(['u.state_id' => (int) $state]);
        }

        $total = $query->count();
        self::log("XS Sync: starting sync for {$total} user(s)" . ($state !== null ? " [state={$state}]" : ''));
        Console::startProgress(0, $total, 'XS User Sync ');

        $success = 0;
        $failed  = 0;
        $settingsForm = new SettingsForm();

        $xsCompanyId = $settingsForm->xs_company_id;
        if (empty($xsCompanyId) && \Yii::$app->has('xsHelperUser')) {
            $xsCompanyId = \Yii::$app->xsHelperUser->server_company_id;
        }

        foreach ($query->each() as $index => $user) {
            /** @var User $user */
            $fullName = trim($user->full_name ?: ($user->first_name . ' ' . $user->last_name));

            if ($user->state_id == User::STATE_DELETED) {
                $deleteUrl = '/api/employee/delete?emp_code=' . urlencode($user->id);
                if (!empty($xsCompanyId)) {
                    $deleteUrl .= '&company_id=' . urlencode($xsCompanyId);
                }
                $result = $this->apiRequest($deleteUrl);
            } else {
                $payload = [
                    'emp_code'    => (string) $user->id,
                    'full_name'   => $fullName,
                    'state_id'    => $user->state_id,
                    'company_id'  => $xsCompanyId,
                ];
                if (!empty($user->profile_file) || (!empty($user->profile) && !empty($user->profile->profile_image))) {
                    $payload['image_url'] = $user->getImageAbsoluteUrl();
                }

                $result = $this->apiRequest('/api/employee/add', $payload);
            }

            if ($result === true) {
                $success++;
                self::log("XS Sync – User #{$user->id} ({$fullName})");
            } else {
                $failed++;
                self::error("XS Sync FAIL – User #{$user->id} ({$fullName}) => " . $result);
            }

            Console::updateProgress($index + 1, $total);
        }

        Console::endProgress();

        self::log("XS Sync complete. Success: {$success}  Failed: {$failed}  Total: {$total}");
        $this->stdout("Done. Success: {$success}  Failed: {$failed}  Total: {$total}\n", Console::FG_GREEN);

        return $failed > 0 ? 2 : 0;
    }
}
