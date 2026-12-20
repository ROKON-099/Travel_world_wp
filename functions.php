<?php
if (!defined('ABSPATH')) exit;
$modules=['setup','enqueue','helpers','customizer','widgets','security','template-hooks'];
foreach($modules as $module){$file=get_template_directory().'/inc/'.$module.'.php';if(file_exists($file))require_once $file;}
