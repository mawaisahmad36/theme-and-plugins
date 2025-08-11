<?php 
global $nokri;
$sidebar_style = isset($nokri['job_search_sidebar_style']) ? $nokri['job_search_sidebar_style'] : '1';
if ($sidebar_style == '1') {
    if ( is_active_sidebar( 'search_sidebar' ) ) {  
        dynamic_sidebar('search_sidebar');  
    }
} elseif ($sidebar_style == '2') {
    if ( is_active_sidebar( 'job_sidebar_minimal' ) ) {  
        dynamic_sidebar('job_sidebar_minimal');  
    }
}