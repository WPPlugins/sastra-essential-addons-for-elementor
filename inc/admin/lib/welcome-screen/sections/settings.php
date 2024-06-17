<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>
<div class="tmpcoder-settings-page">
    <form method="post" action="options.php">
        <?php 
            // Settings
            settings_fields( 'tmpcoder-settings' );
            do_settings_sections( 'tmpcoder-settings' );
        ?>
        <div class="tmpcoder-settings inte-settings common-box-shadow">
            <div class="tmpcoder-settings-group">
                <div class="tmpcoder-setting">
                    <h4>
                        <span class="mailchimp-label"><?php esc_html_e( 'MailChimp API Key', 'sastra-essential-addons-for-elementor' ); ?></span>
                    </h4>
                        
                    <a class="mailchimp-link" href="https://mailchimp.com/help/about-api-keys/" target="_blank"><?php esc_html_e( 'How to get MailChimp API Key?', 'sastra-essential-addons-for-elementor' ); ?></a>
                    <input type="text" name="tmpcoder_mailchimp_api_key" id="tmpcoder_mailchimp_api_key" value="<?php echo esc_attr(get_option('tmpcoder_mailchimp_api_key')); ?>">
                </div>
                <div class="tmpcoder-settings-group tmpcoder-settings-group-woo">
                    <div class="tmpcoder-settings-group-inner">
                    <?php if ( !tmpcoder_is_availble() ) : ?>

                        <div class="tmpcoder-settings-group-tooltip">
                            <div class="tmpcoder-setting">
                                <div class="tmpcoder-setting-inner">
                                    <h4>
                                        <span><?php esc_html_e( 'Shop Page: Products Per Page', 'sastra-essential-addons-for-elementor' ); ?></span>
                                        <br>
                                    </h4>
                                    <input type="text" value="6" disabled>
                                </div>
                                <div class="tmpcoder-setting-tooltip">
                                    <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                        <span class="dashicons dashicons-lock"></span>
                                        <span class="dashicons dashicons-unlock"></span>
                                    </a>
                                    <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                </div>
                            </div>
                            <div class="tmpcoder-setting">
                                <div class="tmpcoder-setting-inner">
                                    <h4>
                                        <span><?php esc_html_e( 'Product Category: Products Per Page', 'sastra-essential-addons-for-elementor' ); ?></span>
                                        <br>
                                    </h4>
                                    <input type="text" value="6" disabled>
                                </div>
                                <div class="tmpcoder-setting-tooltip">
                                    <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                        <span class="dashicons dashicons-lock"></span>
                                        <span class="dashicons dashicons-unlock"></span>
                                    </a>
                                    <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                </div>
                            </div>
                            <div class="tmpcoder-setting">
                                <div class="tmpcoder-setting-inner">
                                    <h4>
                                        <span><?php esc_html_e( 'Product Tag: Products Per Page', 'sastra-essential-addons-for-elementor' ); ?></span>
                                        <br>
                                    </h4>
                                    <input type="text" value="6" disabled>
                                </div>
                                <div class="tmpcoder-setting-tooltip">
                                    <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                        <span class="dashicons dashicons-lock"></span>
                                        <span class="dashicons dashicons-unlock"></span>
                                    </a>
                                    <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php do_action('tmpcoder_woocommerce_settings'); ?>
                    <?php endif; ?>
                    </div>

                    <?php
                        if ( tmpcoder_is_availble() ) {
                            ?>
                            
                                <div class="tmpcoder-woo-template-info">
                                    <div class="tmpcoder-woo-template-title">
                                        <h4>Add Wishlist To My Account</h4>
                                        <span>Adds wishlist menu item to my account widget</span>
                                    </div>
                                    <input type="checkbox" name="tmpcoder_add_wishlist_to_my_account" id="tmpcoder_add_wishlist_to_my_account" <?php echo checked( get_option('tmpcoder_add_wishlist_to_my_account', 'on'), 'on', false ); ?>>
                                    <label for="tmpcoder_add_wishlist_to_my_account"></label>
                                </div>

                                <div class="tmpcoder-woo-template-info tmpcoder-compare-wishlist">
                                    <?php
                                        $pages = get_pages(); // Get all pages on the site
                                        $current_page = get_option( 'tmpcoder_wishlist_page' ); // Get the current selected page
                                        echo '<label for="tmpcoder_wishlist_page">Select Wishlist Page</label>';
                                        echo '<select name="tmpcoder_wishlist_page" id="tmpcoder_wishlist_page" >';
                                        
                                        foreach ( $pages as $page ) {
                                            $selected = ( $current_page == $page->ID ) ? 'selected="selected"' : '';
                                            echo '<option value="' . esc_attr($page->ID) . '" ' . esc_attr($selected) . '>' . esc_html($page->post_title) . '</option>';
                                        }
                                        echo '</select>';
                                    ?>
                                </div>

                                <div class="tmpcoder-woo-template-info tmpcoder-compare-wishlist">
                                    <?php
                                        $pages = get_pages(); // Get all pages on the site
                                        $current_page = get_option( 'tmpcoder_compare_page' ); // Get the current selected page
                                        echo '<label for="tmpcoder_compare_page">Select Compare Page</label>';
                                        echo '<select name="tmpcoder_compare_page" id="tmpcoder_compare_page" >';
                                        
                                        foreach ( $pages as $page ) {
                                            $selected = ( $current_page == $page->ID ) ? 'selected="selected"' : '';
                                            echo '<option value="' . esc_attr($page->ID) . '" ' . esc_attr($selected) . '>' . esc_html($page->post_title) . '</option>';
                                        }
                                        echo '</select>';
                                    ?>
                                </div>
                          
                            <?php

                        }
                        else
                        {
                            ?>

                            <div class="tmpcoder-settings-group-tooltip">
                                <div class="tmpcoder-woo-template-info tmpcoder-setting tmpcoder-add-wishlist">
                                    <div class="tmpcoder-setting-inner">
                                        <div class="tmpcoder-woo-template-title">
                                            <h4>Add Wishlist To My Account</h4>
                                            <span>Adds wishlist menu item to my account widget</span>
                                        </div>
                                        <input type="checkbox" id="tmpcoder_add_wishlist_to_my_account" disabled="disabled">
                                        <label for="tmpcoder_add_wishlist_to_my_account"></label>
                                    </div>
                                    <div class="tmpcoder-setting-tooltip">
                                        <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                            <span class="dashicons dashicons-lock"></span>
                                            <span class="dashicons dashicons-unlock"></span>
                                        </a>
                                        <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                    </div>
                                </div>

                                <div class="tmpcoder-woo-template-info tmpcoder-compare-wishlist tmpcoder-setting">
                                    <div class="tmpcoder-setting-inner">
                                        <?php
                                            echo '<label for="tmpcoder_wishlist_page">Select Wishlist Page</label>';
                                            echo '<select name="tmpcoder_wishlist_page" id="tmpcoder_wishlist_page" disabled>';
                                            echo '<option>Select Wishlist Page</option>';
                                            echo '</select>';
                                        ?>
                                    </div>
                                    <div class="tmpcoder-setting-tooltip">
                                        <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                            <span class="dashicons dashicons-lock"></span>
                                            <span class="dashicons dashicons-unlock"></span>
                                        </a>
                                        <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                    </div>
                                </div>
                                
                                <div class="tmpcoder-woo-template-info tmpcoder-compare-wishlist tmpcoder-setting">
                                    <div class="tmpcoder-setting-inner">
                                        <?php 
                                        echo '<label for="tmpcoder_compare_page">Select Compare Page</label>';
                                        echo '<select name="tmpcoder_compare_page" id="tmpcoder_compare_page" disabled>';
                                        echo '<option>Select Compare Page</option>';     
                                        echo '</select>';
                                        ?>
                                    </div>
                                    <div class="tmpcoder-setting-tooltip">
                                        <a href="<?php echo esc_attr(TMPCODER_PURCHASE_PRO_URL) ?>?ref=tmpcoder-plugin-backend-settings-woo-pro#purchasepro" class="tmpcoder-setting-tooltip-link" target="_blank">
                                            <span class="dashicons dashicons-lock"></span>
                                            <span class="dashicons dashicons-unlock"></span>
                                        </a>
                                        <div class="tmpcoder-setting-tooltip-text"><?php esc_html_e( 'Upgrade to Pro', 'sastra-essential-addons-for-elementor' ); ?></div>
                                    </div>
                                </div>  
                            </div>
                            <?php
                        }
                    ?>
                </div>
            </div>
            <?php submit_button( '', 'tmpcoder-options-button' ); ?>
        </div>  
        <div class="welcome-backend-loader">
            <img src="<?php echo esc_url(TMPCODER_ADDONS_ASSETS_URL.'images/backend-loader.gif'); ?>" alt="" width="80" height="80" />
        </div>
        <div class="tmpcoder-settings-saved">
            <span><?php esc_html_e('Options Updated', 'sastra-essential-addons-for-elementor'); ?></span>
            <span class="dashicons dashicons-smiley"></span>
        </div>
    </form>
</div>