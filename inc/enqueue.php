<?php
if(!defined('ABSPATH'))exit;
function cft_assets(){
 $u=get_template_directory_uri();$v=wp_get_theme()->get('Version');
 wp_enqueue_style('cft-bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',[],'5.3.3');
 wp_enqueue_style('cft-icons','https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',[],'1.11.3');
 $css=['tokens','base','layout','main','components/header','components/footer','components/buttons','components/forms','components/cards','components/sections','pages/home','pages/page','pages/blog','pages/contact','responsive/tablet','responsive/mobile'];
 foreach($css as $f)wp_enqueue_style('cft-'.str_replace('/','-',$f),$u.'/assets/css/'.$f.'.css',[], $v);
 wp_enqueue_style('cft-style',$u.'/style.css',[], $v);
 wp_enqueue_script('cft-bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',[],'5.3.3',true);
 $js=['utils','main','components/menu','components/accordion','components/modal','components/slider','pages/home','pages/contact'];
 foreach($js as $f)wp_enqueue_script('cft-'.str_replace('/','-',$f),$u.'/assets/js/'.$f.'.js',['cft-bootstrap'],$v,true);
}
add_action('wp_enqueue_scripts','cft_assets');
