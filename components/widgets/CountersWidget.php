<?php

namespace app\components\widgets;

use app\components\common\AppWidget;
use app\components\helpers\AppHelper;
use Yii;

class CountersWidget extends AppWidget
{
    public function run()
    {
        if (!AppHelper::isProd()) {
            return null;
        }

        $hideJivoSite = !AppHelper::isGuest();
        $currentRoute = Yii::$app->requestedRoute;
        $excludeRoutes = [
            'ticket'
        ];

        if ($currentRoute) {
            foreach ($excludeRoutes as $excludeRoute) {
                if (strpos($excludeRoute, $currentRoute) !== false) {
                    $hideJivoSite = false;
                    break;
                }
            }
        }

        return $this->render('countersWidget', ['hideJivoSite' => $hideJivoSite]);
    }
}