<?php
if(!defined('ABSPATH'))exit;
function cft_widgets(){register_sidebar(['name'=>__('Footer Area','common-figma-theme'),'id'=>'footer-area','before_widget'=>'<div class="widget">','after_widget'=>'</div>','before_title'=>'<h4>','after_title'=>'</h4>']);}
add_action('widgets_init','cft_widgets');
