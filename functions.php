<?php
/*
Plugin name: Kaamfu Admin Alert 
Version: 1.0
    dev work is going on. A custom message can be shown with admin settings optionally disabled.
Author: Kaamfu Inc.
Plugin URI: https://kaamfu.io/
Author URI: https://kaamfu.io/
*/


/***********Create Admin Menu***********/


function kaa_admin_menu() {
    add_menu_page("Kaamfu Admin Alert", "Admin Alert", "manage_options", "kaamfu-admin-alert", "settings_page");
}
add_action( 'admin_menu', 'kaa_admin_menu', 99);

    /**********Include CSS and Scripts**********/
    function kaa_admin_scripts() {

        $plugin_folder_path = plugins_url('', __FILE__);

        wp_enqueue_style('kaa_admin-css', $plugin_folder_path . '/style.css?v=1.1.7');
    }
    add_action( 'admin_enqueue_scripts', 'kaa_admin_scripts' );
    /**********Include CSS and Scripts**********/

    /**********Admin Settings Page**********/
    function settings_page() {


        $output = '<div id="wpbody" role="main" class="kaa_body">
                    <div id="wpbody-content">
                        <div class="wrap">';
        
        $output.= '<h1 class="wp-heading-inline">Kaamfu Admin Alert</h1>';

        $kaa_dashboard_message = (empty(get_option('kaa_dashboard_message'))) ? '' : get_option('kaa_dashboard_message');
        $kaa_allowdashboard = (get_option('kaa_allowdashboard')!='on' || empty(get_option('kaa_allowdashboard'))) ? '' : 'checked="checked" value="'.get_option('kaa_allowdashboard').'"';
        $msg_from_status =   (get_option('msg_from_status')!='on' || empty(get_option('msg_from_status'))) ? '' : 'checked="checked" value="'.get_option('msg_from_status').'"';
        $kaa_allowadminfunc = (empty(get_option('kaa_allowadminfunc'))) ? '' : 'checked="checked" value="'.get_option('kaa_allowadminfunc').'"';

        $kaa_message_from = get_option('kaa_message_from');

        if (empty($_REQUEST['alert'])) { } else { 
            $output.= '<div id="message" class="notice notice-success"><p><strong>Kaamfu backend alert settings updated successfully.</strong></p></div>';
        }

        if (!empty($_REQUEST['alert-error'])){ 

            $output_msg .= '<div id="message" ><p><strong style="color:red;">There cannot be empty text when this setting is ON.</strong></p></div>';
        }

        $dev_sel = ( $kaa_message_from =='dev' ) ? 'checked=checked' : '';
        $comp_sel = ( $kaa_message_from =='company' ) ? 'checked=checked' : '';


        $output.='<form method="post" id="backendalert">
                    <table class="widefat kaa-wrapper striped">
                        <tbody>
                        <tr class="importer-item">
                         <td colspan="2" style="background: #fff;
                         border-bottom: 1px solid #ccc;"><p style="margin-bottom:0px;">
                         Kaamfu Admin Alert can be used to prevent any changes by a user when dev work is going on. A custom message can be shown with admin settings optionally disabled.
                         </p> 
                        </td></tr>
                            <tr class="importer-item">
                                <td class="desc" style="width: 60px;">
                                    <span class="importer-title"><b>ON/OFF</b></span>
                                </td>
                                <td class="desc">
                                    <span class="importer-title"><b>Message</b></span>
                                </td>
                            </tr>

                           
                            <tr class="importer-item">
                                <td class="desc" style="width: 60px;">
                                    <span class="importer-desc">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" id="allowdashboard" '.$kaa_allowdashboard.' name="allowdashboard" />
                                            <label class="form-check-label" for="allowdashboard">Allow</label>
                                        </div>
                                    </span>
                                </td>
                                <td class="desc dasboard-notice">
                                    <span id="custom-editor-container" class="importer-desc ">
                                        <textarea class="widefat" id="dashboard_message" rows="3" style="width: 100%; resize: none;" placeholder="Your message for Dashboard alert!" name="dashboard_message">'.$kaa_dashboard_message.'</textarea>
                                    </span>
                                    <p style="padding-top: 5px;padding-bottom: 5px;margin-bottom: 0px;">
                                    <span class="msg_from_option" ><b>Message from</b></span>
                                    <span class="msg_from_option">
                                   <input type="radio" name="message_from" class="message_from" value="dev" '.$dev_sel.' style="width: 14px;height: 16px;"><span style="position: relative;top: 1.3px;"> Dev</span>
                                   &nbsp;<input type="radio" name="message_from"  class="message_from" value="company" '.$comp_sel.' style="width: 14px;height: 16px;"><span style="position: relative;top: 1.3px;"> Company</span>
                                </span>
                                </p>
                                    <span class="err_msg" style="color:red;"></span>
                                </td>
                            </tr>

                            <tr class="admin-function-disable" style="background:#fff;">
                                

                                <td class="desc" style="width: 60px;">
                                <div class="form-check form-switch" style="float:left;">
                                <input type="checkbox" id="allowadminfunc" '.$kaa_allowadminfunc.' name="allowadminfunc" />
                                <label class="form-check-label" for="allowadminfunc">Allow</label>
                                </div>

                                </td>

                                <td>
                                Disable admin functionality (Post/Page updates, Plugin management, Theme file editor, Add/delete/edit users).
                                </td>
                               
                            </tr>

                            <tr class="importer-item">
                                <td class="import-system">
                                    <input type="button" id="saveform" class="button button-primary" value="Save Settings" name="savepermissions" />
                                </td>
                                <td style="text-align:right"><a href="https://kaamfu.io/" target="_blank" class="kaamfu-link">Kaamfu Inc.</a></td>
                            </tr>


                        </tbody>
                    </table>
                </form>';

        $output.= '<script>
                        
                        var allowdashboard = jQuery("#allowdashboard:checked").val();

                        if(allowdashboard=="on"){
                            jQuery(".admin-function-disable,.msg_from_option").css({"pointer-events":"all","opacity":"1"});
                            jQuery(".msg_from_option input").removeAttr("disabled");
                        }
                        else{
                            jQuery(".admin-function-disable,.msg_from_option").css({"pointer-events":"none","opacity":"0.6"});
                            jQuery(".msg_from_option input").attr("disabled", "disabled");
                        }

                        jQuery("#allowdashboard").click(function() {
                            if (!jQuery(this).is(":checked")) {
                               jQuery(".admin-function-disable,.msg_from_option").css({"pointer-events":"none","opacity":"0.6"})
                               jQuery("#allowadminfunc").prop("checked", false);
                               jQuery(".msg_from_option input").attr("disabled", "disabled");
                            } else {
                                jQuery(".msg_from_option input").removeAttr("disabled");
                                jQuery(".admin-function-disable,.msg_from_option").css({"pointer-events":"all","opacity":"1"});
                            }
                        });

                        jQuery("form #saveform").click(function(){
                            var ajaxUrl = "'.admin_url('admin-ajax.php').'";

                            var dashboard_message = jQuery("#dashboard_message").val();
                            var allowdashboard = jQuery("#allowdashboard:checked").val();
                            var allowadminfunc = jQuery("#allowadminfunc:checked").val();
                            var message_from = jQuery(".message_from:checked").val();
                            var msg_from_status = jQuery("#msg_from_status:checked").val();

                            jQuery.post(ajaxUrl, {
                                action: "update_alert_settings",
                                dashboard_message: dashboard_message,
                                allowdashboard: allowdashboard,
                                allowadminfunc: allowadminfunc,
                                message_from: message_from,
                                msg_from_status: msg_from_status
                            })
                            .success(function(data) {
                                // jQuery(".notification").html(data);
                                // location.reload("&allow=done");
                                const url = new URL(location.href);

                                var allowdashboard = jQuery("#dashboard_message").val();


                                if(data=="error")
                                {
                                    jQuery("#dashboard_message").addClass("error-field");
                                    jQuery(".dasboard-notice .err_msg").html("<strong>There cannot be empty text when this setting is ON.</strong>");
                                    url.searchParams.delete("alert", "kaamfu");
                                    url.searchParams.set("alert-error", "kaamfu");
                                } else{   
                                    url.searchParams.delete("alert-error", "kaamfu");
                                    url.searchParams.set("alert", "kaamfu");
                                    location.assign(url.search);
                                }

                               
                            });
                        });

                        jQuery("#dashboard_message").on("focus", function(){
                            jQuery(this).removeClass("error-field");
                        });



                    </script>';

        $output.='</div></div></div>';

        echo $output;
    }
    /**********Admin Settings Page**********/

    /*************Save Settings*************/
    function update_alert_settings()
    {

        update_option('kaa_dashboard_message', $_REQUEST['dashboard_message'], true);

        $toggle_butt = $_REQUEST['allowdashboard'];


        if( $_REQUEST['dashboard_message']=='')
        $toggle_butt = 'off';
        


        update_option('kaa_allowdashboard', $toggle_butt, true);

        update_option('kaa_allowadminfunc', $_REQUEST['allowadminfunc'], true);
        update_option('kaa_message_from', $_REQUEST['message_from'], true);
        update_option('msg_from_status',$_REQUEST['msg_from_status'],true);


        if( $_REQUEST['dashboard_message']=='' && $_REQUEST['allowdashboard']=='on'){
            echo "error";
            update_option('kaa_allowadminfunc', '',true);
            update_option('msg_from_status','',true);
        }
       

        die();
    }
    add_action('wp_ajax_nopriv_update_alert_settings', 'update_alert_settings'); 
    add_action('wp_ajax_update_alert_settings', 'update_alert_settings');
    /*************Save Settings*************/
/***********Create Admin Menu***********/


/**********Disable Settings menu**********/
function disable_settings_menu() {
    if (empty(get_option('kaa_allowadminfunc'))) {
        ''; //do nothing
    } 
    else {
        remove_menu_page('options-general.php');
    }
}
add_action('admin_menu', 'disable_settings_menu');

function disable_mytheme_action() {


   if (!empty(get_option('kaa_allowadminfunc'))) {
      define('DISALLOW_FILE_EDIT', TRUE);
      define( 'DISALLOW_FILE_MODS', true );
    } else {
       define('DISALLOW_FILE_EDIT', false);
       define( 'DISALLOW_FILE_MODS', false );
    }

}
add_action('admin_init','disable_mytheme_action',1);   

/**********Disable Settings menu**********/


/**********Disable User changes**********/
function remove_users_capability() {
    global $wp_roles;
    
    $capabilities_to_remove = array(
        'create_users',
        'edit_users',
        'delete_users',
        'promote_users',
        'remove_users',
        // 'list_users',
        'add_users',
    );

    foreach ($wp_roles->roles as $role => $data) {
        $role_object = get_role($role);

        if ($role_object) {
            foreach ($capabilities_to_remove as $cap) {

                if (empty(get_option('kaa_allowadminfunc'))) {
                    $role_object->add_cap($cap);
                } 
                else {
                    $role_object->remove_cap($cap);
                }
            }
        }
    }
}
add_action('admin_init', 'remove_users_capability');
/**********Disable User changes**********/


/*********Disable Plugin changes*********/
function restrict_plugin_management_capabilities() {
    global $wp_roles;

    $capabilities_to_remove = array(
        // 'activate_plugins',
        'install_plugins',
        'edit_plugins',
        'deactivate_plugins',
        'delete_plugins',
    );

    foreach ($wp_roles->roles as $role => $data) {
        $role_object = get_role($role);

        if ($role_object) {
            foreach ($capabilities_to_remove as $cap) {

                if (empty(get_option('kaa_allowadminfunc'))) {
                    $role_object->add_cap($cap);
                }
                else {
                    $role_object->remove_cap($cap);
                }
            }
        }
    }
}
add_action('admin_init', 'restrict_plugin_management_capabilities');
/*********Disable Plugin changes*********/


/*********Disable Backend actions*********/
function disablePluginActions()
{
    $output = '<script>
                jQuery(document).ready(function(){
                    jQuery(".plugin-title .row-actions").remove();
                    jQuery("#auto-updates").remove();
                    jQuery(".column-auto-updates").remove();
                    jQuery(".bulkactions").remove();
                    jQuery(".check-column").remove();
                    jQuery(".auto-update-disabled").remove();

                    setTimeout(function(){
                        jQuery(".theme-id-container").remove();
                        jQuery(".add-new-theme").remove();
                    },10);
                });
            </script>';

    if (empty(get_option('kaa_allowadminfunc'))) { 
        // do nothing
    }
    else {
        echo $output;
    }
}
add_action('admin_footer', 'disablePluginActions');
/*********Disable Backend actions*********/


/*********Disable Post type changes*********/
function disable_post_save_update_autosave($maybe_empty, $postarr) {
    
    foreach (get_post_types('', 'names') as $key => $value)
    {
        $disabled_post_types[] = $value; 
    }
    

    $disabled_post_types[] = 'location';
    $disabled_post_types[] = 'practice';
    $disabled_post_types[] = 'specialist';

    $kaa_dashboard_message = (empty(get_option('kaa_dashboard_message'))) ? '' : get_option('kaa_dashboard_message');

    if (isset($postarr['ID']) && in_array($postarr['post_type'], $disabled_post_types, true)) {
        $message = sprintf(
            __('%s saving, '.$kaa_dashboard_message),
            ucfirst($postarr['post_type'])
        );

        if (empty(get_option('kaa_allowadminfunc'))) {
            ''; //do nothing
        } 
        else {
            wp_die($message, ucfirst($postarr['post_type']) . ' Update Error', array('back_link' => true));
        }
    }

    return $maybe_empty;
}
add_filter('wp_insert_post_empty_content', 'disable_post_save_update_autosave', 999, 2);
/*********Disable Post type changes*********/


/*********Custom Message Notice*********/
function custom_dashboard_message() {

    $kaa_dashboard_message = (empty(get_option('kaa_dashboard_message'))) ? '' : get_option('kaa_dashboard_message');

    $kaa_message_from = get_option('kaa_message_from');
    $msg_from_status  = get_option('msg_from_status');

    $msg_from = '<b>Message from '.$kaa_message_from.': </b> ';

    $message = '<div class="notice notice-error custom-notice">';
    $message .= '<p>'.$msg_from.$kaa_dashboard_message.'</p>';
    $message .= '</div>';

    echo $message;
}

function display_custom_dashboard_message() {

    if (get_option('kaa_allowdashboard') == 'off' || empty(get_option('kaa_allowdashboard'))) {
        ''; //do nothing
    } 
    else {
        add_action('admin_notices', 'custom_dashboard_message', 0);
    }
}
add_action('admin_init', 'display_custom_dashboard_message');
/*********Custom Message Notice*********/

/************* Revert all capabilities ***********/
function allowall()
{
    global $wp_roles;

    $user_capabilities = array(
        'create_users',
        'edit_users',
        'delete_users',
        'promote_users',
        'remove_users',
        'list_users',
        'add_users',
    );
    foreach ($wp_roles->roles as $role => $data) {
        $role_object = get_role($role);

        if ($role_object) {
            foreach ($user_capabilities as $cap) {
                $role_object->add_cap($cap);
            }
        }
    }

    $plugin_capabilities = array(
        'activate_plugins',
        'install_plugins',
        'edit_plugins',
        'deactivate_plugins',
        'delete_plugins',
    );
    foreach ($wp_roles->roles as $role => $data) {
        $role_object = get_role($role);

        if ($role_object) {
            foreach ($plugin_capabilities as $cap) {
                $role_object->add_cap($cap);
            }
        }
    }
}
register_deactivation_hook(__FILE__, 'allowall' );
/************* Revert all capabilities ***********/
?>