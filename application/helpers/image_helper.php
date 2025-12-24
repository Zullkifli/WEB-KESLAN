<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('processImageUrl'))
{

    function processImageUrl($url) {
        $allowed_prefix = 'https://sirs.kemkes.go.id/fo/';

        if (!empty($url) && strpos($url, $allowed_prefix) === 0) {
            return $url; 
        }
        return null;
    }
}