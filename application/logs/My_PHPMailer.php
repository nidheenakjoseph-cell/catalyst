<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class My_PHPMailer {
    function My_PHPMailer() {
        //local
        // require_once('PHPMailer/PHPMailerAutoload.php');
        include_once APPPATH.'/third_party/PHPMailer-6.0.7/src/PHPMailer.php';
        //include_once APPPATH.'/third_party/PHPMailer/PHPMailerAutoload.php';
        
        //server 
       // include base_url().'/var/www/html/gen/BMW/application/third_party/PHPMailer/PHPMailerAutoload.php';
    }
}


?>
