<?php
if(!defined('ABSPATH'))exit;
function cft_setup(){
 add_theme_support('title-tag');add_theme_support('post-thumbnails');add_theme_support('custom-logo');
 add_theme_support('html5',['search-form','comment-form','comment-list','gallery','caption','style','script']);
 add_theme_support('responsive-embeds');
 register_nav_menus(['primary'=>__('Primary Navigation','common-figma-theme'),'footer'=>__('Footer Navigation','common-figma-theme')]);
}
add_action('after_setup_theme','cft_setup');
