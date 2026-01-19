<?php 
    session_start();
    require 'details.php';
    // include 'ip_security.php';
    
    if (isset($_GET['refer']) && $_GET['refer'] != null) {
        $domain = DOMAIN;
            header('location: https://'.$domain.'/user/register.php');
            $_SESSION['ref'] = $_GET['refer'];
      } else {
          
      }
?>


<!doctype html>
<html lang="en" class="dark">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= NAME ?> - Home</title>
    <link rel="icon" href="uploads/<?= FAV ?>" />
    <link href="style.css" rel="stylesheet" />
  </head>
  
  <!-- Smartsupp Live Chat script -->
<script type="text/javascript">
var _smartsupp = _smartsupp || {};
_smartsupp.key = 'f29b88d337bb7277751d1f2a92c407f203116181';
window.smartsupp||(function(d) {
  var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
  s=d.getElementsByTagName('script')[0];c=d.createElement('script');
  c.type='text/javascript';c.charset='utf-8';c.async=true;
  c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
})(document);
</script>
<noscript> Powered by <a href=“https://www.smartsupp.com” target=“_blank”>Smartsupp</a></noscript>


<script>window.gtranslateSettings = {"default_language":"en","detect_browser_language":true,"wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"usa"}}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>