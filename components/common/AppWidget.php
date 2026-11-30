<?php

namespace app\components\common;

use app\models\Project;
use app\models\User;
use Yii;
use yii\base\Widget;

/**
 * Class AppWidget
 * @package app\components\common
 */
class AppWidget extends Widget
{
    public $userId;
    public $projectId;
    public $chartId;
    public $integrationId;

    public function init()
    {
        if ($this->projectId) {
            $project = Project::findOne($this->projectId);
            $this->userId = $project->user_id;
        } else {
            $user = User::getCurrentUser();
            $project = Project::getCurrentProject();
            $this->projectId = $project->id ?? null;
            $this->userId = $user->id ?? null;
            if (!$this->integrationId) {
                $this->integrationId = Yii::$app->request->get('integration_id');
            }
            $this->chartId = uniqid('chart');
        }
        parent::init();
    }
}
