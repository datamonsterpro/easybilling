<?php

use app\components\Translate;

/**
 * Translate text
 * @param string $word
 * @param array $params
 * @return string
 */
function t($word, array $params = [])
{
    return Translate::t($word, $params);
}

/**
 * Translate array of values
 * @param array $values
 * @return array
 */
function ta(array $values)
{
    return Translate::translateArray($values);
}