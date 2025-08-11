<?php
/* Template Name: Invite Template */
get_header();
?>

<section class="invite-candidate-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2><?php echo esc_html__('Invite Candidate','nokri') ?></h2>
                <form id="invitationForm">
                    <input type="hidden" name="action" value="send_invitation">
                    <?php wp_nonce_field('invite_candidate_nonce', 'security'); ?>

                    <label for="candidateName"><?php echo esc_html__('Candidate Name:','nokri') ?></label>
                    <input type="text" id="candidateName" name="candidateName" required><br><br>
                    
                    <label for="email"><?php echo esc_html__('Email:','nokri') ?></label>
                    <input type="email" id="email" name="email" required><br><br>
                    
                    <label for="jobTitle"><?php echo esc_html__('Job Title:','nokri') ?></label>
                    <input type="text" id="jobTitle" name="jobTitle" required><br><br>
                    
                    <button type="submit"><?php echo esc_html__('Send Invitation','nokri') ?></button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
