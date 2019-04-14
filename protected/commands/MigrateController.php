<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\models\File;
use app\modules\comment\models\Comment;
use app\modules\pms\models\Project;
use yii\console\Controller;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;

class MigrateController extends Controller
{

    const MAX = 1200;

    public function actionProjects()
    {
        $last = Project::find()->select([
            'id'
        ])
            ->orderBy([
            'id' => SORT_DESC
        ])
            ->scalar();

        if ($last != null)
            $i = (int) $last;

        // $i = 0;

        while ($i < self::MAX) {
            $i ++;
            echo "Loading :" . $i . PHP_EOL;
            $data_json = @file_get_contents("http://192.168.10.33/api/project/view/id/" . $i);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                continue;
            }

            $project = Project::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($project != null) {
                continue;
            }
            // VarDumper::dump ( $detail );

            $project = new Project();
            $project->loadDefaultValues();
            $project->setAttributes($detail);
            $project->id = $detail['id'];
            $project->created_on = $detail['create_time'];
            $project->updated_on = $detail['update_time'];

            $transaction = \Yii::$app->db->beginTransaction();
            try {
                echo "Saving Project: " . $project->email . PHP_EOL;
                if (! $project->save()) {
                    throw new \Exception($project->errorsString);
                }

                if (! empty($detail['files'])) {
                    foreach ($detail['files'] as $file) {
                        echo "Loading File: " . $file['name'] . PHP_EOL;
                        $attachment = new File();
                        $attachment->loadDefaultValues();
                        $attachment->model_id = $project->id;
                        $attachment->model_type = get_class($project);
                        $attachment->type_id = 0;
                        $attachment->create_time = $file['create_time'];
                        if (\Yii::$app instanceof \Yii\console\Application)
                            $attachment->created_by_id = 1;

                        if ($project instanceof Project) {
                            $attachment->resume_id = $project->id;
                            $attachment->type_id = 1;
                        }

                        $attachment->name = basename($file['name']);
                        $filename = UPLOAD_PATH . StringHelper::basename($attachment->model_type) . '_' . $attachment->model_id . '_' . $attachment->name;
                        if (file_exists($filename))
                            unlink($filename);
                        @file_put_contents($filename, file_get_contents($file['key']));
                        $attachment->size = @filesize($filename);
                        $attachment->key = basename($filename);
                        echo "Saving File: " . $attachment->name . PHP_EOL;
                        if (! $attachment->save()) {
                            VarDumper::dump($attachment->errors);
                            // return null;
                        }
                    }
                }
                if (! empty($detail['comments'])) {
                    foreach ($detail['comments'] as $comment) {
                        $model = new Comment();
                        $model->loadDefaultValues();
                        $model->setAttributes($comment);
                        $model->model_type = get_class($project);
                        $model->model_id = $project->id;
                        $model->comment = $comment['comment'];
                        $model->created_on = $comment['create_time'];
                        $model->created_by_id = 1;
                        echo "Saving Comment :" . $model->comment . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model->errors);
                            // return false;
                        }
                    }
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
}