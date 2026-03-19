<?php

class WTA_States
{

    public static function register($states)
    {

        $states['TW'] = array(

            'TPE' => '台北市',
            'NWT' => '新北市',
            'KEE' => '基隆市',
            'TAO' => '桃園市',
            'HSQ' => '新竹縣',
            'HSZ' => '新竹市',
            'MIA' => '苗栗縣',
            'TXG' => '台中市',
            'CHA' => '彰化縣',
            'NAN' => '南投縣',
            'YUN' => '雲林縣',
            'CYQ' => '嘉義縣',
            'CYI' => '嘉義市',
            'TNN' => '台南市',
            'KHH' => '高雄市',
            'PIF' => '屏東縣',
            'ILA' => '宜蘭縣',
            'HUA' => '花蓮縣',
            'TTT' => '台東縣',
            'PEN' => '澎湖縣',
            'KIN' => '金門縣',
            'LIE' => '連江縣'

        );

        return $states;

    }

}