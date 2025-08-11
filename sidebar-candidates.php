<?php
global $nokri;
$sidebar_style = isset($nokri['cand_search_sidebar_style']) ? $nokri['cand_search_sidebar_style'] : '1';
if ($sidebar_style == '1') {
    if ( is_active_sidebar( 'candidates_sidebar' ) ) {  
        dynamic_sidebar('candidates_sidebar');  
    }
} elseif ($sidebar_style == '2') {
    if ( is_active_sidebar( 'candidates-sidebar-minimal' ) ) {  
        dynamic_sidebar('candidates-sidebar-minimal');  
    }
}

