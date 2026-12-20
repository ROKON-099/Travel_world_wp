<?php
if(!defined('ABSPATH'))exit;
function cft_part($name,$args=[]){get_template_part('template-parts/'.$name,null,$args);}
function cft_image($key,$fallback=''){return esc_url(get_theme_mod($key,$fallback));}
