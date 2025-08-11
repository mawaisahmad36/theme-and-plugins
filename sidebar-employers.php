<?php  
global $nokri;
$sidebar_style = isset($nokri['emp_search_sidebar_style']) ? $nokri['emp_search_sidebar_style'] : '1';
if ($sidebar_style == '1') {
    if ( is_active_sidebar( 'employers_sidebar' ) ) {  
        dynamic_sidebar('employers_sidebar');  
    }
} elseif ($sidebar_style == '2') {
    if ( is_active_sidebar( 'employers_sidebar_minimal' ) ) {  
        dynamic_sidebar('employers_sidebar_minimal');  
    }
}
