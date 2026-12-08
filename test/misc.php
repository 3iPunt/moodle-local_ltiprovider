<?php

   function curPageURL() {
      $pageURL = (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] != "on")
             ? 'http'
             : 'https';
      $pageURL .= "://";
      $pageURL .= $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
      return $pageURL;
   }

  function zip_open_and_read_entry($file_name, $zip_file) {
    if ( ! class_exists('ZipArchive') ) {
       echo("<!-- ZipArchive is not supported in this PHP -->\n");
       return;
    }

    $zip = new ZipArchive();
    if ( $zip->open($file_name) !== true ) return;

    $buf = $zip->getFromName($zip_file);
    $zip->close();
    if ( $buf === false ) return;
    return $buf;
  }

$default_desc = str_replace("CUR_URL", str_replace("lms.php", "tool.php", curPageURL()), 
'<?xml version="1.0" encoding="UTF-8"?>
<basic_lti_link xmlns="http://www.imsglobal.org/services/cc/imsblti_v1p0" 
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <title>A Simple Descriptor</title>
  <custom>
    <parameter key="Cool:Factor">120</parameter>
  </custom>
  <launch_url>CUR_URL</launch_url>
</basic_lti_link>');

?>

