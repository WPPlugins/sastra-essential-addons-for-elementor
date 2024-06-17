<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class TMPCODER_Remote_Api {

    function __construct() {

    }

    static function get_prebuilt_demos(){

        $req_params = array(
            'action'    => 'import_demo',
            'theme'     => TMPCODER_CURRENT_THEME_NAME,
            'version'   => TMPCODER_CURRENT_THEME_VERSION,
            'plugin'   => 'sastra-addons-for-elementor',
        );

        if ( defined('TMPCODER_PLUGIN_VER') ){
            $req_params['plugin_version'] = TMPCODER_PLUGIN_VER;
        }

        $options = array(
            'timeout'    => ( ( defined('DOING_CRON') && DOING_CRON ) ? 30 : 3 ),
            'user-agent' => 'tmpcoder-plugin-user-agent',
            'headers' => array( 'Referer' => site_url() ),
        );
        
        $theme_request = wp_remote_get(add_query_arg($req_params,TMPCODER_UPDATES_URL), $options);

        if ( ! is_wp_error( $theme_request ) && wp_remote_retrieve_response_code($theme_request) == 200){

            $theme_response = wp_remote_retrieve_body($theme_request);
            $theme_response = (array) json_decode($theme_response);
            return $theme_response;
            
        }else{
            return array('status' => 'error', 'message'=> $theme_request->get_error_message());
        }
    }
}