<?php
/* Template Name: Page Employer */

/**
 * The template for displaying Pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#page-search
 *
 * @package nokri
 */
$current_user_id = get_current_user_id();
get_header();
global $nokri;
$title = '';
if (isset($_GET['emp_title']) && $_GET['emp_title'] != "") {
    $title = sanitize_text_field($_GET['emp_title']);
}
if (isset($_GET['layout']) && $_GET['layout'] != "") {
    $layout = sanitize_text_field($_GET['layout']);
}
$cands_qry = array(
    'key' => '_sb_reg_type',
    'value' => '1',
    'compare' => '='
);

$order = 'DESC';
$orderby = 'meta_value';
if (isset($_GET['order']) && $_GET['order'] == 'name') {
    $orderby = 'display_name';
    $order = 'ASC';
} elseif (isset($_GET['order']) && $_GET['order'] == 'date') {
    $orderby = 'registered';
    $order = 'DESC';
}
$location_qry = '';
if (isset($_GET['job-location']) && $_GET['job-location'] != "") {
    $location_qry = array(
        'key' => '_emp_custom_location',
        'value' => $_GET['job-location'],
        'compare' => 'like'
    );
}
$skills_qry = '';
if (isset($_GET['emp_skills']) && $_GET['emp_skills'] != "") {
    $skills_qry = array(
        'key' => '_emp_skills',
        'value' => $_GET['emp_skills'],
        'compare' => 'like'
    );
}
// total no of User to display
$limit = isset($nokri['user_pagination']) ? $nokri['user_pagination'] : 10;
$page = (get_query_var('paged')) ? get_query_var('paged') : 1;
$offset = ($page * $limit) - $limit;
// Query args
$args = array(
    'search' => "*" . esc_attr($title) . "*",
    'order' => $order,
    'orderby' => array(
        $orderby,
        'registered',
    ),
    'number' => $limit,
    'offset' => $offset,
    'role__in' => array('editor', 'administrator', 'subscriber'),
    'meta_query' => array(
        array(
            'relation' => 'OR',
            array(
                'key' => '_emp_feature_profile',
                'compare' => 'NOT EXISTS'
            ),
            array(
                'key' => '_emp_feature_profile',
                'compare' => 'EXISTS'
            ),
        ),
        array(
            'key' => '_sb_is_member',
            'compare' => 'NOT EXISTS'
        ),
        $cands_qry,
        $location_qry,
        $skills_qry
    )
);
// Create the WP_User_Query object
$wp_user_query = new WP_User_Query($args);
// Get the results
$users = $wp_user_query->get_results();
$total_users = $wp_user_query->get_total();
$pages_number = ceil($total_users / $limit);

if ($total_users > 0) {
    $users_found = esc_html__("Employer found", 'nokri') . " " . '(' . $total_users . ')';
} else {
    $users_found = esc_html__("No Employer found", 'nokri');
}
/* search section bg */
$list_bg_url = '';
if (isset($nokri['candidate_list_bg_img'])) {
    $list_bg_url = nokri_getBGStyle('candidate_list_bg_img');
}

$emp_layout = (isset($nokri['emp_listing_style']) && $nokri['emp_listing_style'] != "") ? $nokri['emp_listing_style'] : "1";
$emp_Search_layout = (isset($nokri['emp_search_page_style']) && $nokri['emp_search_page_style'] != "") ? $nokri['emp_search_page_style'] : "1";
$bread_crumb = '';
if($emp_Search_layout == '2' || $emp_Search_layout == '3') {
    $bread_crumb = '<section class="nk-menu-breadcrumb">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="'.esc_url(home_url('/')).'">Home</a></li>
                                            <li class="breadcrumb-item"><a href="'.esc_url(home_url('/')).'">Pages</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Employers Search</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </section>';
}

?>
<?php  echo nokri_returnEcho($bread_crumb); 
if ($emp_Search_layout == '3') { 
    require get_template_directory() . '/template-parts/search-pages/nk-emp-horizon-search-grid.php';
} elseif ($emp_Search_layout == '1' || $emp_Search_layout == '2') {
?>

<section class="n-search-page n-user-page nk-cand-search-with-filter employer-prf-list-section nk-add-custom-candidates employer-prf-grid-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <?php if ($emp_Search_layout == '1') { ?>
                        <aside class="new-sidebar">
                            <div class="heading">
                                <h4> <?php echo esc_html__("Search Filters", "nokri"); ?></h4>
                                <a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo esc_html__("Clear All", "nokri"); ?></a>
                                
                            </div>
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                <?php echo get_sidebar('employers'); ?>
                            </div>
                        </aside>
                        <?php } elseif ($emp_Search_layout == '2') { ?>
                            <div class="md-side-bar">
                                <div class="filter-box">
                                    <h3><?php echo esc_html__("Search Filters", "nokri"); ?></h3>
                                    <a href="<?php echo esc_url(get_the_permalink()); ?>"><span><?php echo esc_html__("Clear Result", "nokri"); ?></span></a>
                                </div>
                                <div class="search-box">
                                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                        <?php echo get_sidebar('employers'); ?>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12">
                        <?php if($emp_Search_layout == '1') {
                            require get_template_directory() . '/template-parts/search-pages/nk-emp-defalut-search-grid.php';
                        } elseif ($emp_Search_layout == '2') {
                            require get_template_directory() . '/template-parts/search-pages/nk-emp-minimal-search-grid.php';
                        } ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 nopadding">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <?php echo nokri_user_pagination($pages_number, $page); ?>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
}

get_footer();
