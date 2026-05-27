<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Redirect_handler extends CI_Controller {
    public function logo_redirect() {
        redirect('https://www.aeduplay.com/assets/img/logo.png', 'location', 301);
    }
}
