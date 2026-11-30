<?php

namespace app\components\closingDocs;

use app\components\helpers\DateHelper;

/**
 * Class ClosingDocsParser
 * @package app\components\closingDocs
 */
class ClosingDocsParser
{
    //40215;https://docs.utmstat.com/2019-10/40215-rlz_1-31.07.2019-B1ACCE29CC2598D875728A1C3E700.pdf
    const PATTERN = "/\d+;(https:\/\/docs.utmstat.com\/\d{4}-\d{2}\/(\d+)-(.*)-(\d{2}\.\d{2}\.\d{4})-([0-9A-Z]+)\..*)/iu";

    /**
     * @var array
     */
    private $data = [];


    /**
     * Load content
     * @param $content
     */
    public function load($content)
    {
        $this->parse($content);
    }

    /**
     * Parse content
     * @param string $content
     */
    private function parse($content)
    {
        preg_match_all(self::PATTERN, $content, $matches);

        if (count($matches) !== 6) {
            return;
        }

        foreach ($matches[0] as $index => $match) {
            $this->data[] = [
                'url' => $matches[1][$index],
                'customer_id' => $matches[2][$index],
                'month_at' => DateHelper::formatAsFrom($matches[4][$index]),
                'hash' => $matches[5][$index]
            ];
        }

    }

    /**
     * Get parsed data
     * @return array
     */
    public function getData()
    {
        return $this->data;
    }
}