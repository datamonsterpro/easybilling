<?php

namespace app\components\helpers;

class YoutubeHelper
{
    /**
     * Get video id
     * @param $url
     * @return string|null
     */
    public static function getVideoId($url)
    {
        $urlQuery = parse_url($url, PHP_URL_QUERY);
        $id = null;
        if ($urlQuery){
            parse_str($urlQuery, $urlQueryParts);

            $id = $urlQueryParts['v'] ?? null;

            if (!$id) {
                $id = trim(parse_url($url, PHP_URL_PATH), '/');
            }
        }

        return $id;
    }

}