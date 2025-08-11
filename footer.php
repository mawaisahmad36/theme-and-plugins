<?php
global $nokri;
$dashboard_page = $footer_style = '';

$current_id = get_current_user_id();
$user_check = get_user_meta($current_id, '_sb_reg_type', true);
$notifications = $notify = '';
if ($user_check == 1 || $user_check == "1") {
    $notifications = nokri_get_employer_dashboard_notify();
    if ($notifications != '') {
        $notifications = $notifications;
        $notify = true;
    } else {
        $notify = false;
        $notifications = esc_html__('No Notifications found', 'nokri');
    }
    ?>
    <div id="notify-modal" class="notify-modal modal fade resume-action-modal" role="dialog">
        <div class="cp-loader"></div>
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo esc_html('Notifications', 'nokri'); ?></h4>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <ul class="note-modal-list">
                        <?php echo nokri_returnEcho($notifications); ?>
                    </ul>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal"><?php // echo esc_html('Close', 'nokri'); ?></button> -->
                    <a class="btn n-btn-flat btn-mid" href="<?php echo esc_url(home_url()); ?>/dashboard/?tab-data=resume-notification">
                        <!-- <button type="button" class="btn n-btn-flat btn-mid"> -->
                            <?php  echo esc_html('See All Notifications', 'nokri'); ?>
                        <!-- </button> -->
                </a>
                </div>
            </div>
            <input type="hidden" id="header-notifications" value="<?php echo esc_attr($notify); ?>">
        </div>
    </div>
    <?php
} else {
    if ($user_check == 0 || $user_check == "0") {
        $notifications = nokri_get_candidates_dashboard_notify();
        if ($notifications != '') {
            $notifications = $notifications;
            $notify = true;
        } else {
            $notifications = esc_html__('No Notifications found', 'nokri');
            $notify = false;
        }
    ?>
        <div id="notify-modal" class="notify-modal modal fade resume-action-modal" role="dialog">
            <div class="cp-loader"></div>
            <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><?php echo esc_html('Notifications', 'nokri'); ?></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <ul class="note-modal-list">
                            <?php echo nokri_returnEcho($notifications); ?>
                            <?php
                                if(class_exists('Sb_Chat')) {
                                    ?>
                                        <li class="chat-notification-list">
                                            <div class="chat-nofif">
                                                <a href=""><?php echo esc_html__('You have ', 'nokri');?> <span class="chat-notify-nokri"><?php echo esc_html__('(0)', 'nokri');?></span> <?php echo esc_html__(' unread messages', 'nokri'); ?></a>
                                            </div>
                                        </li>
                                    <?php
                                }
                            ?>
                            
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <!-- <button type="button" class="btn btn-default" data-dismiss="modal"><?php // echo esc_html('Close', 'nokri'); ?></button> -->
                        <a class="btn n-btn-flat btn-mid" href="<?php echo esc_url(home_url()); ?>/dashboard/?candidate-page=jobs-notification">
                            <!-- <button type="button" class="btn n-btn-flat btn-mid"> -->
                                <?php echo esc_html('See All Notifications', 'nokri'); ?>
                            <!-- </button> -->
                        </a>
                    </div>
                </div>
                <input type="hidden" id="header-notifications" value="<?php echo esc_attr($notify); ?>">
            </div>
        </div>
<?php
    }
}
$is_elementor_footer = isset($nokri['is_elementor_footer']) ? $nokri['is_elementor_footer'] : false;
if ($is_elementor_footer == false) {
    /* Search page lay out */
    $search_page_layout = ( isset($nokri['search_page_layout']) && $nokri['search_page_layout'] != "" ) ? $nokri['search_page_layout'] : "";
    /* dashboard page */
    $dashboard_page = ( isset($nokri['sb_dashboard_page']) && $nokri['sb_dashboard_page'] != "" ) ? $nokri['sb_dashboard_page'] : "";
    if ((isset($nokri['select_footer_layout'])) && $nokri['select_footer_layout'] != '') {
        $footer_style = ($nokri['select_footer_layout']);
    }
    /* No footer in map search */
    if ($search_page_layout == '3' && basename(get_page_template()) == 'page-search.php') {
        
    } else {
        if (basename(get_page_template()) != 'page-dashboard.php') {
            $specific_footer_style = get_post_meta(get_the_ID(), '_selected_footer', true);
            if($specific_footer_style) {
                switch ($specific_footer_style) {
                    case 'footer_style_1':
                        get_template_part('template-parts/footers/footer', 1);
                        break;
                    case 'footer_style_2':
                        get_template_part('template-parts/footers/footer', 2);
                        break;
                    case 'footer_style_3':
                        get_template_part('template-parts/footers/footer', 3);
                        break;
                    case 'footer_style_4':
                        get_template_part('template-parts/footers/footer', 4);
                        break;
                    case 'footer_style_5':
                        get_template_part('template-parts/footers/footer', 5);
                        break;
                    case 'footer_style_6':
                        get_template_part('template-parts/footers/footer', 6);
                        break;
                }
            } else {
                get_template_part('template-parts/footers/footer', $footer_style);
            }
            
        }
    }
    /* Hidden Inputs */
    ?>
    </div>
    <?php
    if (isset($nokri['banners_code_footer']) && $nokri['banners_code_footer'] != '') {
        echo ''.($nokri['banners_code_footer']);
    }
    ?> 
    <?php if ((isset($nokri['scroll_to_top'])) && $nokri['scroll_to_top'] == '1') { ?>
        <a href="#" class="scrollup btn-theme"><i class="fa fa-chevron-up"></i></a>
        <?php
    } echo nokri_authorization();
    wp_footer();
    /* Email job alerts */
    ?>
    <?php
} else {
    // Elementor `footer` location
    if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) {
        get_template_part('template-parts/footer');
    }
    /* Search page layout */
    $search_page_layout = ( isset($nokri['search_page_layout']) && $nokri['search_page_layout'] != "" ) ? $nokri['search_page_layout'] : "";
    /* dashboard page */
    $dashboard_page = ( isset($nokri['sb_dashboard_page']) && $nokri['sb_dashboard_page'] != "" ) ? $nokri['sb_dashboard_page'] : "";
    /* Hidden Inputs */
    ?>
    </div>
    <?php
    if (isset($nokri['banners_code_footer']) && $nokri['banners_code_footer'] != '') {
        echo ''.($nokri['banners_code_footer']);
    }
    ?> 
    <?php if ((isset($nokri['scroll_to_top'])) && $nokri['scroll_to_top'] == '1') { ?>
        <a href="#" class="scrollup btn-theme"><i class="fa fa-chevron-up"></i></a>
        <?php
    } echo nokri_authorization();
    wp_footer();
    /* Email job alerts */
    ?>
<?php } 
 ?>


</body>
</html>