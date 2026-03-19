<?php

class WTA_Cities
{

    public static function register($cities)
    {

        $json = file_get_contents(
            WTA_PATH . 'data/taiwan-districts.json'
        );

        $cities['TW'] = json_decode($json, true);

        return $cities;

    }

}