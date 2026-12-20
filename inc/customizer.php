<?php
if(!defined('ABSPATH'))exit;
function cft_customize($wp){
 $wp->add_section('cft_home',['title'=>__('Homepage Content','common-figma-theme'),'priority'=>30]);
 foreach(['home_eyebrow'=>'Welcome','home_title'=>'Build a website from your Figma design','home_text'=>'Replace this content and imagery to match your design.','home_button'=>'Explore','home_button_url'=>'#sections'] as $key=>$value){
  $wp->add_setting($key,['default'=>$value,'sanitize_callback'=>'sanitize_text_field']);
  $wp->add_control($key,['section'=>'cft_home','label'=>ucwords(str_replace('_',' ',$key)),'type'=>'text']);
 }
 $wp->add_setting('home_image',['sanitize_callback'=>'esc_url_raw']);
 $wp->add_control(new WP_Customize_Image_Control($wp,'home_image',['section'=>'cft_home','label'=>__('Hero image','common-figma-theme')]));
}
add_action('customize_register','cft_customize');
