<?php
get_header();

global $nokri;

if (post_password_required()) {
    echo get_the_password_form();
} else {
    $user_id = get_current_user_id();
    /* Sigin Page */
    $signin_page = '';
    if ((isset($nokri['sb_sign_in_page'])) && $nokri['sb_sign_in_page'] != '') {
        $signin_page = ($nokri['sb_sign_in_page']);
    }
    /* package Page */
    $package_page = '';
    if ((isset($nokri['package_page'])) && $nokri['package_page'] != '') {
        $package_page = ($nokri['package_page']);
    }
    /* Candidate search mode */
    if (isset($nokri['cand_search_mode']) && $nokri['cand_search_mode'] == "2") {
        if (!is_user_logged_in()) {
            echo nokri_redirect(esc_url(get_the_permalink($signin_page)));
        }
    }
    /* search section bg */
    $list_bg_url = '';
    if (isset($nokri['candidate_list_bg_img'])) {
        $list_bg_url = nokri_getBGStyle('candidate_list_bg_img');
    }
    /* Template Name: Candidates */
    $title = '';
    if (isset($_GET['cand_title']) && $_GET['cand_title'] != "") {
        $title = sanitize_text_field($_GET['cand_title']);
    }
    $level = '';
    if (isset($_GET['cand_level']) && $_GET['cand_level'] != "") {
        $level = sanitize_text_field($_GET['cand_level']);
    }
    if (isset($_GET['cand_level_search']) && $_GET['cand_level_search'] != "") {
        $level = '';
        $level = sanitize_text_field($_GET['cand_level_search']);
    }
    $skills = '';
    if (isset($_GET['cand_skills']) && $_GET['cand_skills'] != "") {
        $skills = sanitize_text_field($_GET['cand_skills']);
    }

    $type_qry = '';
    if (isset($_GET['cand_type']) && $_GET['cand_type'] != "") {
        $type_qry = array(
            'key' => '_cand_type',
            'value' => $_GET['cand_type'],
            'compare' => '='
        );
    }

    $level_qry = '';
    if ((isset($_GET['cand_level']) && $_GET['cand_level'] != "") || (isset($_GET['cand_level_search']) && $_GET['cand_level_search'] != "")) {
        $level_qry = array(
            'key' => '_cand_level',
            'value' => $level,
            'compare' => '='
        );
    }

    $skills_qry = '';
    if (isset($_GET['cand_skills']) && $_GET['cand_skills'] != "") {
        $skills_qry = array(
            'key' => '_cand_skills',
            'value' => $_GET['cand_skills'],
            'compare' => 'like'
        );
    }
    $experience_qry = '';
    if (isset($_GET['cand_experience']) && $_GET['cand_experience'] != "") {
        $experience_qry = array(
            'key' => '_cand_experience',
            'value' => $_GET['cand_experience'],
            'compare' => '='
        );
    }
    $min_salary = isset($_GET['min']) ? $_GET['min'] : '';
    $max_salary = isset($_GET['max']) ? $_GET['max'] :'';
    // echo $min_salary . ' ' . $max_salary;

    $salary_range_qry = '';
    if ($min_salary !== '' && $max_salary !== '') {
        $salary_range_qry = array(
            'key' => '_cand_salary_range',
            'value' => array((int)$min_salary, (int)$max_salary),
            'type' => 'NUMERIC',
            'compare' => 'BETWEEN'
        );
    }

    $salary_qry = '';
    if (isset($_GET['cand-salary']) && $_GET['cand-salary'] != "") {
        $salary_qry = array(
            'key' => '_cand_salary_range',
            'value' => $_GET['cand-salary'],
            'compare' => '='
        );
    }

    $salary_type_qry = '';
    if (isset($_GET['cand-salary-type']) && $_GET['cand-salary-type'] != "") {
        $salary_type_qry = array(
            'key' => '_cand_salary_type',
            'value' => $_GET['cand-salary-type'],
            'compare' => '='
        );
    }
    $salary_type_curren = '';
    if (isset($_GET['cand-salary-currency']) && $_GET['cand-salary-currency'] != "") {
        $salary_type_curren = array(
            'key' => '_cand_salary_curren',
            'value' => $_GET['cand-salary-currency'],
            'compare' => '='
        );
    }
    $location_qry = '';
    if (isset($_GET['job-location']) && $_GET['job-location'] != "") {
        $location_qry = array(
            'key' => '_cand_custom_location',
            'value' => $_GET['job-location'],
            'compare' => 'like'
        );
    }

    $headline_qry = '';
    if (isset($_GET['cand-headline']) && $_GET['cand-headline'] != "") {
        $headline_qry = array(
            'key' => '_user_headline',
            'value' => $_GET['cand-headline'],
            'compare' => 'like'
        );
    }
    $gender_qry = '';
    if (isset($_GET['cand-gender']) && $_GET['cand-gender'] != "") {
        $gender_qry = array(
            'key' => '_cand_gender',
            'value' => $_GET['cand-gender'],
            'compare' => '='
        );
    }
    $qualification_qry = '';
    if (isset($_GET['cand-qualification']) && $_GET['cand-qualification'] != "") {
        $qualification_qry = array(
            'key' => '_cand_qualification',
            'value' => $_GET['cand-qualification'],
            'compare' => '='
        );
    }
    $cands_qry = array(
        'key' => '_sb_reg_type',
        'value' => '0',
        'compare' => '='
    );
    $view_style = '';
    if (isset($_GET['layout']) && $_GET['layout'] === 'list') {
        $view_style = $_GET['layout'];
    } elseif (isset($_GET['layout']) && $_GET['layout'] === 'grid') {
        $view_style = $_GET['layout'];
    }
    $order = 'DESC';
    $orderby = 'meta_value';
    if (isset($_GET['order']) && $_GET['order'] == 'name') {
        $orderby = 'display_name';
        $order = 'ASC';
    } elseif (isset($_GET['order']) && $_GET['order'] == 'date') {
        $orderby = 'registered';
        $order = 'DESC';
    }
    // total no of User to display
    $limit = isset($nokri['user_pagination']) ? $nokri['user_pagination'] : 10;
    $page = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $offset = ($page * $limit) - $limit;
    // Query args
    $args = array(
        'search' => "" . esc_attr($title) . "*",
        'order' => $order,
        'orderby' => array(
            $orderby,
            'registered',
        ),
        'number' => $limit,
        'offset' => $offset,
        'role__in' => array('editor', 'administrator', 'subscriber'),
        'paged ' => $page,
        'meta_query' => array(
            array(
                'relation' => 'OR',
                array(
                    'key' => '_is_candidate_featured',
                    'compare' => 'NOT EXISTS'
                ),
                array(
                    'key' => '_is_candidate_featured',
                    'compare' => 'EXISTS'
                )
            ),
            $type_qry,
            $cands_qry,
            $level_qry,
            $skills_qry,
            $salary_qry,
            $salary_range_qry,
            $salary_type_qry,
            $salary_type_curren,
            $experience_qry,
            $location_qry,
            $headline_qry,
            $gender_qry,
            $qualification_qry
        ),
    );
    // Create the WP_User_Query object
    $wp_user_query = new WP_User_Query($args);
    // Get the results
    $users = $wp_user_query->get_results();
    $total_users = $wp_user_query->get_total();
    $pages_number = ceil($total_users / $limit);
    if ($total_users > 0) {
        $users_found = esc_html__("Candidates found", 'nokri') . " " . '(' . $total_users . ')';
    } else {
        $users_found = esc_html__("No candidates found", 'nokri');
    }
    /* Search allowed */
    $is_allowed = nokri_is_cand_search_allowed();

    if (!$is_allowed) {
        echo nokri_redirect(esc_url(get_the_permalink($package_page)));
    }
    /* Layout style */
    $style = (isset($nokri['cand_listing_style']) && $nokri['cand_listing_style'] != "") ? $nokri['cand_listing_style'] : "1";

    $show_mob_filter = isset($nokri['search_mobile_filter']) ? $nokri['search_mobile_filter'] : false;


    $search_page = isset($nokri['cand_search_page_style']) ? $nokri['cand_search_page_style'] : '1';
    $bread_crumb = '';
    if ($search_page == '2') {
        $bread_crumb = '<section class="nk-menu-breadcrumb">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="'. esc_url(home_url('/')) .'">' . esc_html__('Home','nokri') . '</a></li>
                                            <li class="breadcrumb-item"><a href="javascript:void(0);">' . esc_html__('Pages','nokri') . '</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">' . esc_html__('Candidate Search','nokri') . '</li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </section>';
    }
    $sidebar_style = isset($nokri['cand_search_sidebar_style']) ? $nokri['cand_search_sidebar_style'] : '1';
    
    if($sidebar_style == '1') {
        $style_classes = 'new-sidebar candidate-sidebar';
    } elseif ($sidebar_style == '2') {
        $style_classes = 'md-side-bar';
    }
?>
<?php 
echo nokri_returnEcho($bread_crumb); 
if ($search_page == '3') {
    require get_template_directory() . '/template-parts/search-pages/nk-cand-hori-search.php';
}
if ($search_page == '2' || $search_page == '1') {
?>


    <section class="n-featured-candidates nk-srh-list-filter nk-cand-search-with-filter n-search-page nk-ftrd-candidates nk-add-custom-candidates">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <aside class="<?php echo esc_attr($style_classes); echo esc_attr($show_mob_filter) ? 'mobile-filters' : ''; ?>">
                                <div class="heading">
                                    <h4> <?php echo esc_html__("Search Filters", 'nokri'); ?></h4>
                                    <a href="<?php echo esc_url(get_the_permalink($nokri['candidates_search_page'])); ?>"><?php echo esc_html__("Clear All", 'nokri'); ?></a>
                                </div>
                               
                                <div class="accordion" id="accordionExample">
                                    <?php echo get_sidebar('candidates'); ?>
                                </div>

                            </aside>

                            <?php if ($show_mob_filter ) {?>
                                <div class="mobile-filters-btn">
                                    <a class="btn n-btn-flat" href="javascript:void(0);"><?php esc_html_e("Filters", "nokri"); ?><i class="fa fa-filter"></i></a>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="n-search-main">
                                <?php if($search_page == '1') { ?>
                                    <div class="n-bread-crumb">
                                        <ol class="breadcrumb">
                                            <li> <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__("Home", 'nokri'); ?></a></li>
                                            <li class="active"><a href="javascript:void(0);" class="active"><?php echo esc_html__("Candidate Search", 'nokri'); ?></a></li>
                                        </ol>
                                    </div>
                                
                                    <div class="heading-area">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-12">
                                                <h4><?php echo esc_html($users_found); ?></h4>
                                            </div>
                                            <div class="col-md-4 col-sm-12">
                                                <form method="GET" id="candiate_order">
                                                    <select class="js-example-basic-single form-control candidates_orders" data-allow-clear="true" data-placeholder="<?php echo esc_attr__("Select option", 'nokri'); ?>" style="width: 100%" name="order">
                                                        <option value="0"><?php echo esc_html__("Select order", 'nokri'); ?></option>
                                                        <option value="name" <?php if (isset($_GET['order']) && $_GET['order'] == 'name') echo "selected=selected"; ?>><?php echo esc_html__("Alphabatically", 'nokri'); ?></option>
                                                        <option value="date" <?php if (isset($_GET['order']) && $_GET['order'] == 'date') echo "selected=selected"; ?>><?php echo esc_html__("New registered", 'nokri'); ?></option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="top-result-bar">
                                <div class="left-cont">
                                    <p class="txt"><?php echo esc_html__("Showing","nokri"); ?> <span><?php echo esc_html($total_users); ?></span> <?php echo esc_html__("results","nokri"); ?></p>
                                </div>
                                <div class="right-cont">
                                    <form method="GET" id="candiate_order">
                                        <select class="js-example-basic-single form-control candidates_orders" data-allow-clear="true" data-placeholder="<?php echo esc_attr__("Select option", 'nokri'); ?>" style="width: 100%" name="order" onchange="document.getElementById('candiate_order').submit();">
                                            <option value="0"><?php echo esc_html__("Select order", 'nokri'); ?></option>
                                            <option value="name" <?php if (isset($_GET['order']) && $_GET['order'] == 'name') echo "selected=selected"; ?>><?php echo esc_html__("Alphabetically", 'nokri'); ?></option>
                                            <option value="date" <?php if (isset($_GET['order']) && $_GET['order'] == 'date') echo "selected=selected"; ?>><?php echo esc_html__("New registered", 'nokri'); ?></option>
                                        </select>

                                        <?php
                                        // Preserve current 'order' selection when switching layout
                                        $current_order = isset($_GET['order']) ? $_GET['order'] : '';
                                        $current_layout = isset($_GET['layout']) ? $_GET['layout'] : 'grid'; // default to grid
                                        ?>

                                        <a href="?order=<?php echo esc_attr($current_order); ?>&layout=grid">
                                            <div class="icon <?php echo esc_attr(($current_layout === 'grid') ? 'active' : ''); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--bx" width="1em" height="1em" viewBox="0 0 24 24">
                                                    <path d="M4 11h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm10 0h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zM4 21h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm10 0h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1z" fill="currentColor"></path>
                                                </svg>
                                            </div>
                                        </a>

                                        <a href="?order=<?php echo esc_attr($current_order); ?>&layout=list">
                                            <div class="icon <?php echo esc_attr(($current_layout === 'list') ? 'active' : ''); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--codicon" width="1em" height="1em" viewBox="0 0 16 16">
                                                    <path fill="currentColor" d="M2 9h9v1H2zm0 3h8v1H2zm0-6h12v1H2zm0-3h11v1H2z"></path>
                                                </svg>
                                            </div>
                                        </a>
                                    </form>
                                </div>
                            </div>
                                <div class="n-search-listing n-featured-jobs">
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="n-company-grids">
                                                <div class="row">
                                                    <div class="n-featured-candidates-box mansi">
                                                        <div class="row">
                                                            <?php
                                                            /* Query User results */
                                                            if (!empty($users)) {
                                                                // Loop through results
                                                                foreach ($users as $user) {
                                                                    $cand_id = $user->ID;
                                                                    echo nokri_candidates_get_grid_layouts($cand_id, $style, $view_style);
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
            </div>
        </div>
    </section>
<?php
}
}
get_footer();
