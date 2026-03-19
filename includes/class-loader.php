<?php

class WTA_Loader
{

    public static function init()
    {

        require_once WTA_PATH . 'includes/class-states.php';
        require_once WTA_PATH . 'includes/class-cities.php';

        add_filter('woocommerce_states', ['WTA_States', 'register']);

        add_filter(
            'ry_wc_city_select_cities',
            ['WTA_Cities', 'register']
        );

    }

}