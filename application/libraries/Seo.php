<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Seo {
  public function __construct() {
    // get main CI object
    $this->CI = & get_instance();
  }
  function get_slug($string) {

    $maxLength=40;
    $sDelimiter = '-';
    $string = urldecode($string);

    $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    $string = preg_replace("/[^a-zA-Z0-9\/_|+ -]/", '', $string);
    $string = substr(preg_replace("/[\/_|+ -]+/", $sDelimiter, $string), 0, $maxLength);
    $string = strtolower(trim($string, '-'));
    return $string;
  }
}
