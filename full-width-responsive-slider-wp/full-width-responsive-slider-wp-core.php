<?php
/**
 * Plugin code. Loaded by the main plugin file once it is safe to do so (see the guard there).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once FWRSW_DIR . 'includes/fwrsw-modern.php';
require_once FWRSW_DIR . 'includes/fwrsw-admin-ui.php';
require_once FWRSW_DIR . 'includes/fwrsw-block.php';
require_once FWRSW_DIR . 'includes/fwrsw-growth.php';
require_once FWRSW_DIR . 'includes/fwrsw-divi-css.php';

add_filter ( 'widget_text', 'do_shortcode' );
add_action ( 'admin_menu', 'fwrsw_responsive_full_width_slider_add_admin_menu' );

register_activation_hook ( FWRSW_FILE, 'fwrsw_full_width_slider_wp_install' );
register_deactivation_hook(FWRSW_FILE,'fwrsw_full_width_slider_remove_access_capabilities');
add_action ( 'wp_enqueue_scripts', 'fwrsw_full_width_slider__load_styles_and_js' );
add_shortcode ( 'fwrsw_print_responsive_full_width_slider_wp', 'fwrsw_print_responsive_full_width_slider_wp_func' );
add_action ( 'admin_notices', 'fwrsw_responsive_full_width_slider__admin_notices' );
add_action('plugins_loaded', 'fwrsw_lang_for_responsive_full_width_slider');
add_filter( 'user_has_cap', 'fwrsw_responsive_full_width_slider_admin_cap_list' , 10, 4 );
add_action( 'wp_ajax_mass_upload_wrsw', 'fwrsw_slider_mass_upload_wrsw' );

function fwrsw_lang_for_responsive_full_width_slider() {
            
            // Translations load automatically from WordPress.org (WP 4.6+), so no load_plugin_textdomain() call is needed.
            add_filter( 'map_meta_cap',  'fwrsw_map_responsive_full_width_slider_meta_caps', 10, 4 );
    }

function fwrsw_map_responsive_full_width_slider_meta_caps( array $caps, $cap, $user_id, array $args  ) {
        
       
        if ( ! in_array( $cap, array(
                                      'fwrsw_responsive_full_width_slider_settings',
                                      'fwrsw_responsive_full_width_slider_view_images',
                                      'fwrsw_responsive_full_width_slider_add_image',
                                      'fwrsw_responsive_full_width_slider_edit_image',
                                      'fwrsw_responsive_full_width_slider_delete_image',
                                      'fwrsw_responsive_full_width_slider_preview',
                                      
                                    ), true ) ) {
            
			return $caps;
         }

       
         
   
        $caps = array();

        switch ( $cap ) {
            
                 case 'fwrsw_responsive_full_width_slider_settings':
                        $caps[] = 'fwrsw_responsive_full_width_slider_settings';
                        break;
              
                 case 'fwrsw_responsive_full_width_slider_view_images':
                        $caps[] = 'fwrsw_responsive_full_width_slider_view_images';
                        break;
              
                case 'fwrsw_responsive_full_width_slider_add_image':
                        $caps[] = 'fwrsw_responsive_full_width_slider_add_image';
                        break;
              
                case 'fwrsw_responsive_full_width_slider_edit_image':
                        $caps[] = 'fwrsw_responsive_full_width_slider_edit_image';
                        break;
              
                case 'fwrsw_responsive_full_width_slider_delete_image':
                        $caps[] = 'fwrsw_responsive_full_width_slider_delete_image';
                        break;
              
                case 'fwrsw_responsive_full_width_slider_preview':
                        $caps[] = 'fwrsw_responsive_full_width_slider_preview';
                        break;
              
                default:
                        
                        $caps[] = 'do_not_allow';
                        break;
        }

      
     return apply_filters( 'fwrsw_responsive_full_width_slider_meta_caps', $caps, $cap, $user_id, $args );
}


 function fwrsw_responsive_full_width_slider_admin_cap_list($allcaps, $caps, $args, $user){
        
        
        if ( ! in_array( 'administrator', $user->roles ) ) {
            
            return $allcaps;
        }
        else{
            
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_settings'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_settings']=true;
            }
            
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_view_images'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_view_images']=true;
            }
            
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_add_image'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_add_image']=true;
            }
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_edit_image'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_edit_image']=true;
            }
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_delete_image'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_delete_image']=true;
            }
            if(!isset($allcaps['fwrsw_responsive_full_width_slider_preview'])){
                
                $allcaps['fwrsw_responsive_full_width_slider_preview']=true;
            }
         
        }
        
        return $allcaps;
        
    }

function  fwrsw_responsive_full_width_slider_add_access_capabilities() {
     
    // Capabilities for all roles.
    $roles = array( 'administrator' );
    foreach ( $roles as $role ) {
        
            $role = get_role( $role );
            if ( empty( $role ) ) {
                    continue;
            }
         
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_settings' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_settings' );
            }
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_view_images' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_view_images' );
            }
         
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_add_image' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_add_image' );
            }
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_edit_image' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_edit_image' );
            }
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_delete_image' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_delete_image' );
            }
            
            if(!$role->has_cap( 'fwrsw_responsive_full_width_slider_preview' ) ){
            
                    $role->add_cap( 'fwrsw_responsive_full_width_slider_preview' );
            }
            
         
    }
    
    $user = wp_get_current_user();
    $user->get_role_caps();
    
}

function  fwrsw_full_width_slider_remove_access_capabilities(){
    
    global $wp_roles;

    if ( ! isset( $wp_roles ) ) {
            $wp_roles = new WP_Roles();
    }

    foreach ( $wp_roles->roles as $role => $details ) {
            $role = $wp_roles->get_role( $role );
            if ( empty( $role ) ) {
                    continue;
            }

            $role->remove_cap( 'fwrsw_responsive_full_width_slider_settings' );
            $role->remove_cap( 'fwrsw_responsive_full_width_slider_view_images' );
            $role->remove_cap( 'fwrsw_responsive_full_width_slider_add_image' );
            $role->remove_cap( 'fwrsw_responsive_full_width_slider_edit_image' );
            $role->remove_cap( 'fwrsw_responsive_full_width_slider_delete_image' );
            $role->remove_cap( 'fwrsw_responsive_full_width_slider_preview' );
       

    }

    // Refresh current set of capabilities of the user, to be able to directly use the new caps.
    $user = wp_get_current_user();
    $user->get_role_caps();
    
}

function fwrsw_save_image_remote($url,$saveto){

    if ( file_exists( $saveto ) ) {
        wp_delete_file( $saveto );
    }

    // Stream the download straight into the destination file (no direct fopen/fwrite).
    $response = wp_safe_remote_get(
        $url,
        array(
            'timeout'  => 30,
            'stream'   => true,
            'filename' => $saveto,
        )
    );

    if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        wp_delete_file( $saveto );
    }
}

/**
 * Redirect from inside an admin page callback, where headers are already sent.
 *
 * @param string $location Relative admin URL, e.g. admin.php?page=...
 */
function fwrsw_admin_js_redirect( $location ) {
    $url = esc_url_raw( admin_url( $location ) );
    echo '<script type="text/javascript">window.location.href="' . esc_js( $url ) . '";</script>';
}

/**
 * Sorting link for the Manage Images table.
 */
function fwrsw_sort_url( $column, $direction, $search_term ) {
    $args = array(
        'page'      => 'responsive_full_width_slider_wp_media_management',
        'order_by'  => $column,
        'order_pos' => $direction,
    );
    if ( '' !== $search_term ) {
        $args['search_term'] = $search_term;
    }
    return add_query_arg( $args, admin_url( 'admin.php' ) );
}


function fwrsw_i13_get_http_response_code_gallery($url) {
    $headers = @get_headers($url);
    return @substr($headers[0], 9, 3);
}



function fwrsw_responsive_full_width_slider__admin_notices() {
    
	if (is_plugin_active ( 'full-width-responsive-slider-wp/full-width-responsive-slider-wp.php' )) {
		
		$uploads = wp_upload_dir ();
		$baseDir = $uploads ['basedir'];
		$baseDir = str_replace ( "\\", "/", $baseDir );
		$pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';
		
		if (file_exists ( $pathToImagesFolder ) and is_dir ( $pathToImagesFolder )) {
			
			if (! wp_is_writable ( $pathToImagesFolder )) {
                            
				echo "<div class='updated'><p>" . esc_html__( 'Full width Slider plugin is active but does not have write permission on', 'full-width-responsive-slider-wp' ) . "</p><p><b>" . esc_html( $pathToImagesFolder ) . "</b> " . esc_html__( 'directory. Please allow write permission.', 'full-width-responsive-slider-wp' ) . "</p></div> ";
			}
		} else {
			
			wp_mkdir_p ( $pathToImagesFolder );
			if (! file_exists ( $pathToImagesFolder ) and ! is_dir ( $pathToImagesFolder )) {
                            
				echo "<div class='updated'><p>" . esc_html__( 'Full width Slider plugin is active but plugin does not have permission to create directory', 'full-width-responsive-slider-wp' ) . "</p><p><b>" . esc_html( $pathToImagesFolder ) . "</b>. " . esc_html__( 'Please create directory inside upload directory and allow write permission.', 'full-width-responsive-slider-wp' ) . "</p></div> ";  
			}
		}
	}
}


function fwrsw_responsive_full_width_slider__add_admin_init() {
    
        
	$url = plugin_dir_url ( __FILE__ );
	
	wp_enqueue_style( 'admincss', plugins_url('/css/admincss.css', __FILE__), array(), fwrsw_asset_ver( 'css/admincss.css' ) );
	wp_enqueue_style( 'full-width-slider-wp', plugins_url('/css/full-width-slider-wp.css', __FILE__ ), array(), fwrsw_asset_ver( 'css/full-width-slider-wp.css' ) );
	wp_enqueue_style( 'full-width-responsive-slider-entypo', plugins_url('/icons/full-width-responsive-slider-entypo.css', __FILE__ ), array(), fwrsw_asset_ver( 'icons/full-width-responsive-slider-entypo.css' ) );
        wp_enqueue_script('jquery');         
        wp_enqueue_script("jquery-ui-core");
        wp_enqueue_script('full-width-responsive-slider-wp-hammer',plugins_url('/js/full-width-responsive-slider-wp-hammer.js', __FILE__ ), array(), fwrsw_asset_ver( 'js/full-width-responsive-slider-wp-hammer.js' ), false );
        wp_enqueue_script('full-width-responsive-slider-wp-slider',plugins_url('/js/full-width-responsive-slider-wp-slider.js', __FILE__ ), array(), fwrsw_asset_ver( 'js/full-width-responsive-slider-wp-slider.js' ), false );
        wp_enqueue_script('jquery.validate',plugins_url('/js/jquery.validate.js', __FILE__), array( 'jquery' ), fwrsw_asset_ver( 'js/jquery.validate.js' ), false );
        fwrsw_register_modern_assets();
        wp_enqueue_style( 'fwrsw-modern' );
        wp_enqueue_script( 'fwrsw-modern' );
        wp_enqueue_style( 'fwrsw-admin-ui' );
       
	
	
	fwrsw_responsive_full_width_slider__admin_scripts_init();
}

function fwrsw_full_width_slider__load_styles_and_js() {
	if (! is_admin ()) {
		
		wp_register_style ( 'full-width-slider-wp', plugins_url ( '/css/full-width-slider-wp.css', __FILE__ ), array(), fwrsw_asset_ver( 'css/full-width-slider-wp.css' ) );
		wp_register_style ( 'full-width-responsive-slider-entypo', plugins_url ( '/icons/full-width-responsive-slider-entypo.css', __FILE__ ), array(), fwrsw_asset_ver( 'icons/full-width-responsive-slider-entypo.css' ) );
		wp_register_script ( 'full-width-responsive-slider-wp-hammer', plugins_url ( '/js/full-width-responsive-slider-wp-hammer.js', __FILE__ ), array(), fwrsw_asset_ver( 'js/full-width-responsive-slider-wp-hammer.js' ), true );
		wp_register_script ( 'full-width-responsive-slider-wp-slider', plugins_url ( '/js/full-width-responsive-slider-wp-slider.js', __FILE__ ), array(), fwrsw_asset_ver( 'js/full-width-responsive-slider-wp-slider.js' ), true );
		
		
           }
}
function fwrsw_full_width_slider_wp_install() {
    
	global $wpdb;
	$table_name = $wpdb->prefix . "e_fw_slider";
	$table_name2 = $wpdb->prefix . "e_fw_slider_settings";
	
        $charset_collate = $wpdb->get_charset_collate();
        
	$sql = "CREATE TABLE " . $table_name . " (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `image_name` varchar(500) NOT NULL,
        `title` varchar(200) NOT NULL,
        `image_description` text  DEFAULT NULL ,
        `HdnMediaSelection` varchar(300)  NOT NULL,
        `createdon` datetime NOT NULL, 
        `slider_id` int(11) NOT NULL DEFAULT '1',
        `link_url` varchar(500) NOT NULL DEFAULT '',
        `link_new_tab` tinyint(1) NOT NULL DEFAULT 0,
         PRIMARY KEY (`id`)
        ) $charset_collate ";

        
	require_once (ABSPATH . 'wp-admin/includes/upgrade.php');
	dbDelta ( $sql );

        //delete_option('fwrsw_full_width_settings');
        $fwrsw_full_width_settings=array('transition_speed' => '1000',
            'slider_Speed' => 1000,
            'ease' =>'ease-out',
            'height' =>500,
            'height_tablets' =>400,
            'height_sphone' =>300,
            'slider_Drag' =>1,
            'slider_Dots' => 1,
            'slider_Dots_prev'=>1,
            'slider_Arrows' => 1,
            'auto_slide' => 0,
            'auto_slide_interval' => 5000,
            'allow_btrans' => 0,
            'slider_engine' => 'modern',
            'pause_on_hover' => 1,

        );


        $existingopt=get_option('fwrsw_full_width_settings');

        if(!is_array($existingopt)){

             update_option('fwrsw_full_width_settings',$fwrsw_full_width_settings);
             update_option('fwrsw_db_version', FWRSW_VERSION);

         }
         else{

                $flag=false;
                if(!isset($existingopt['allow_btrans'])){

                   $flag=true; 
                   $existingopt['allow_btrans']='1'; 

                }
            

              if($flag==true){

                update_option('fwrsw_full_width_settings', $existingopt); 

               }
         }
                
        
        
	$uploads = wp_upload_dir ();
	$baseDir = $uploads ['basedir'];
	$baseDir = str_replace ( "\\", "/", $baseDir );
	$pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';
	wp_mkdir_p ( $pathToImagesFolder );
        fwrsw_responsive_full_width_slider_add_access_capabilities();
        fwrsw_flag_welcome();
        
       
        
        
}
function fwrsw_responsive_full_width_slider_add_admin_menu() {
    
	$hook_suffix = add_menu_page ( __( 'Full Width Slider','full-width-responsive-slider-wp') , __ ( 'Full Width Slider','full-width-responsive-slider-wp' ), 'fwrsw_responsive_full_width_slider_settings', 'responsive_full_width_slider_wp', 'fwrsw_responsive_full_width_slider_wp_admin_options_func', 'dashicons-slides', 58 );
	$hook_suffix=add_submenu_page ( 'responsive_full_width_slider_wp', __ ( 'Slider Settings','full-width-responsive-slider-wp' ), __ ( 'Slider Settings','full-width-responsive-slider-wp' ), 'fwrsw_responsive_full_width_slider_settings', 'responsive_full_width_slider_wp', 'fwrsw_responsive_full_width_slider_wp_admin_options_func' );
	$hook_suffix_image=add_submenu_page ( 'responsive_full_width_slider_wp', __ ( 'Manage Images','full-width-responsive-slider-wp' ), __ ( 'Manage Images','full-width-responsive-slider-wp' ), 'fwrsw_responsive_full_width_slider_view_images', 'responsive_full_width_slider_wp_media_management', 'fwrsw_responsive_full_width_slider_wp_media_management_func' );
	$hook_suffix_prev=add_submenu_page ( 'responsive_full_width_slider_wp', __ ( 'Preview Slider','full-width-responsive-slider-wp' ), __ ( 'Preview Slider','full-width-responsive-slider-wp' ), 'fwrsw_responsive_full_width_slider_preview', 'responsive_full_width_slider_wp_media_preview', 'fwrsw_responsive_full_width_slider_wp_media_preview_func' );
	
	add_action( 'load-' . $hook_suffix , 'fwrsw_responsive_full_width_slider__add_admin_init' );
	add_action( 'load-' . $hook_suffix_image , 'fwrsw_responsive_full_width_slider__add_admin_init' );
	add_action( 'load-' . $hook_suffix_prev , 'fwrsw_responsive_full_width_slider__add_admin_init' );
        
        fwrsw_responsive_full_width_slider__admin_scripts_init();
	
}


function fwrsw_responsive_full_width_slider_wp_admin_options_func(){


         if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_settings' ) ) {

           wp_die( esc_html__( 'Access Denied', 'full-width-responsive-slider-wp' ) );

         } 
         
        if(isset($_POST['btnsave'])){

            if ( !check_admin_referer( 'action_image_add_edit','add_edit_image_nonce')){

                  wp_die('Security check fail'); 
              }

                
            $slider_Speed        = isset( $_POST['slider_Speed'] ) ? intval( wp_unslash( $_POST['slider_Speed'] ) ) : 1000;
            $height              = isset( $_POST['height'] ) ? intval( wp_unslash( $_POST['height'] ) ) : 500;
            $height_tablets      = isset( $_POST['height_tablets'] ) ? intval( wp_unslash( $_POST['height_tablets'] ) ) : 400;
            $height_sphone       = isset( $_POST['height_sphone'] ) ? intval( wp_unslash( $_POST['height_sphone'] ) ) : 300;
            $ease                = isset( $_POST['ease'] ) ? sanitize_text_field( wp_unslash( $_POST['ease'] ) ) : 'ease-out';
            $slider_Drag         = isset( $_POST['slider_Drag'] ) ? intval( wp_unslash( $_POST['slider_Drag'] ) ) : 1;
            $slider_Dots         = isset( $_POST['slider_Dots'] ) ? intval( wp_unslash( $_POST['slider_Dots'] ) ) : 1;
            $slider_Dots_prev    = isset( $_POST['slider_Dots_prev'] ) ? intval( wp_unslash( $_POST['slider_Dots_prev'] ) ) : 1;
            $slider_Arrows       = isset( $_POST['slider_Arrows'] ) ? intval( wp_unslash( $_POST['slider_Arrows'] ) ) : 1;
            $auto_slide          = isset( $_POST['auto_slide'] ) ? intval( wp_unslash( $_POST['auto_slide'] ) ) : 0;
            $auto_slide_interval = isset( $_POST['auto_slide_interval'] ) ? intval( wp_unslash( $_POST['auto_slide_interval'] ) ) : 5000;
            $allow_btrans        = isset( $_POST['allow_btrans'] ) ? intval( wp_unslash( $_POST['allow_btrans'] ) ) : 0; 
           
           
        
            
            
            
            
            $options=array();
            $options['slider_Speed']           =$slider_Speed;
            $options['height']                 =$height;
            $options['height_tablets']         =$height_tablets;
            $options['height_sphone']          =$height_sphone;
            $options['slider_Drag']            =$slider_Drag;
            $options['ease']                   =$ease;
            $options['slider_Dots']            =$slider_Dots;
            $options['slider_Dots_prev']       =$slider_Dots_prev;
            $options['slider_Arrows']          =$slider_Arrows;
            $options['auto_slide']             =$auto_slide;
            $options['auto_slide_interval']    =$auto_slide_interval;
            $options['allow_btrans']           =$allow_btrans;

            $slider_engine = isset( $_POST['slider_engine'] ) ? sanitize_key( wp_unslash( $_POST['slider_engine'] ) ) : 'legacy';
            $options['slider_engine']          = in_array( $slider_engine, array( 'modern', 'legacy' ), true ) ? $slider_engine : 'legacy';
            $options['pause_on_hover']         = isset( $_POST['pause_on_hover'] ) ? intval( wp_unslash( $_POST['pause_on_hover'] ) ) : 1;


            $settings=update_option('fwrsw_full_width_settings',$options); 
            $fwrsw_full_width_slider_msg=array();
            $fwrsw_full_width_slider_msg['type']='succ';
            $fwrsw_full_width_slider_msg['message']=__("Settings saved successfully",'full-width-responsive-slider-wp');
            update_option('fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg);



        }  
        $settings = fwrsw_get_settings();



    ?>
    <div style="width: 100%;">
        <div style="float:left;width:100%;">
            <div class="wrap fwrsw-settings">
                <?php fwrsw_admin_header(); ?>
                <?php
                    $messages=get_option('fwrsw_full_width_slider_msg'); 
                    $type='';
                    $message='';
                    if(isset($messages['type']) and $messages['type']!=""){

                        $type=$messages['type'];
                        $message=$messages['message'];

                    }  


                     if(trim($type)=='err'){ echo "<div class='notice notice-error is-dismissible'><p>"; echo esc_html( $message ); echo "</p></div>";}
                    else if(trim($type)=='succ'){ echo "<div class='notice notice-success is-dismissible'><p>"; echo esc_html( $message ); echo "</p></div>";}
        

                    update_option('fwrsw_full_width_slider_msg', array());     
                ?>      


                <h2><?php echo esc_html__("Slider Settings",'full-width-responsive-slider-wp');?></h2>
                <div id="poststuff">   
                    <div id="post-body" class="metabox-holder columns-2">
                        <div id="post-body-content" >
                                <form method="post" action="" id="scrollersettiings" name="scrollersettiings" >
                                    <div class="stuffbox" id="namediv" style="width:100%;">
                                        <h3><label for="link_name"><?php echo esc_html__("Settings",'full-width-responsive-slider-wp');?></label></h3>
                                        <table cellspacing="0" class="form-list" cellpadding="10">
                                            <tbody>
                                                <tr class="fwrsw-group"><th colspan="2"><span class="dashicons dashicons-performance" aria-hidden="true"></span><?php echo esc_html__( 'Slider Engine', 'full-width-responsive-slider-wp' ); ?></th></tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_engine"><?php echo esc_html__("Slider Engine",'full-width-responsive-slider-wp');?></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="slider_engine" name="slider_engine" class="select">
                                                            <option <?php selected( $settings['slider_engine'], 'modern' ); ?> value="modern"><?php echo esc_html__("Modern (recommended)",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php selected( $settings['slider_engine'], 'legacy' ); ?> value="legacy"><?php echo esc_html__("Legacy",'full-width-responsive-slider-wp');?></option>
                                                        </select>
                                                        <p class="description"><?php echo esc_html__("Modern is faster (no jQuery, first slide loads immediately, responsive images, endless loop, keyboard and screen-reader support). Legacy keeps the original look exactly as before.",'full-width-responsive-slider-wp');?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr class="fwrsw-group"><th colspan="2"><span class="dashicons dashicons-image-crop" aria-hidden="true"></span><?php echo esc_html__( 'Size', 'full-width-responsive-slider-wp' ); ?></th></tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="height"><?php echo esc_html__("Slider Height",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <input id="height" value="<?php echo intval($settings['height']); ?>" name="height"  class="input-text" type="text">           
                                                        <p class="description"><?php echo esc_html__( 'Desktop and large screens (1024px and wider), in pixels.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div> 
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="height_tablets"><?php echo esc_html__("Slider Height Tablets",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <input id="height_tablets" value="<?php echo intval($settings['height_tablets']); ?>" name="height_tablets"  class="input-text" type="text">           
                                                        <p class="description"><?php echo esc_html__( 'Tablets (768px to 1023px wide), in pixels.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div> 
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="height_sphone"><?php echo esc_html__("Slider Height Smartphone",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <input id="height_sphone" value="<?php echo intval($settings['height_sphone']); ?>" name="height_sphone"  class="input-text" type="text">           
                                                        <p class="description"><?php echo esc_html__( 'Phones (narrower than 768px), in pixels.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div> 
                                                    </td>
                                                </tr>

                                                <tr class="fwrsw-group"><th colspan="2"><span class="dashicons dashicons-controls-forward" aria-hidden="true"></span><?php echo esc_html__( 'Transition', 'full-width-responsive-slider-wp' ); ?></th></tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="ease"><?php echo esc_html__("Transition Effect",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="ease" name="ease" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='ease'):?> selected="selected" <?php endif;?>  value="ease" ><?php echo esc_html__("ease",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='linear'):?> selected="selected" <?php endif;?>  value="linear" ><?php echo esc_html__("linear",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='ease-in'):?> selected="selected" <?php endif;?>  value="ease-in" ><?php echo esc_html__("ease-in",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='ease-out'):?> selected="selected" <?php endif;?>  value="ease-out" ><?php echo esc_html__("ease-out",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='ease-in-out'):?> selected="selected" <?php endif;?>  value="ease-in-out" ><?php echo esc_html__("ease-in-out",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='cubic-bezier(.16,.92,0,.8)'):?> selected="selected" <?php endif;?>  value="cubic-bezier(.16,.92,0,.8)" ><?php echo esc_html__("cubic-bezier",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if($settings['ease']=='fade'):?> selected="selected" <?php endif;?>  value="fade" ><?php echo esc_html__("fade",'full-width-responsive-slider-wp');?></option>
                                                            
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( '"fade" cross-fades between slides. Every other option slides sideways using that easing curve.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_Speed"><?php echo esc_html__("Slider Speed",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <input id="slider_Speed" value="<?php echo intval($settings['slider_Speed']); ?>" name="slider_Speed"  class="input-text" type="text">           
                                                        <p class="description"><?php echo esc_html__( 'How long one transition takes, in milliseconds. 1000 = 1 second.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div> 
                                                    </td>
                                                </tr>

                                                <tr id="allow_btrans_row">
                                                    <td class="label">
                                                        <label for="allow_btrans"><?php echo esc_html__("Show Black Stripe Transition",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        
                                                        <select id="allow_btrans" name="allow_btrans" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['allow_btrans'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['allow_btrans'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Sweeps dark vertical stripes across the slider on every slide change.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_Drag"><?php echo esc_html__("Allow drag in slider",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="slider_Drag" name="slider_Drag" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Drag'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Drag'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Lets visitors swipe on touch screens and drag with the mouse.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr class="fwrsw-group"><th colspan="2"><span class="dashicons dashicons-ellipsis" aria-hidden="true"></span><?php echo esc_html__( 'Navigation', 'full-width-responsive-slider-wp' ); ?></th></tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_Arrows"><?php echo esc_html__("Show Arrows",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="slider_Arrows" name="slider_Arrows" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Arrows'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Arrows'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Shows previous / next buttons on both sides of the slider.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_Dots"><?php echo esc_html__("Show Slider Pagination",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="slider_Dots" name="slider_Dots" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Dots'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Dots'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Shows the pager at the bottom of the slider. With Auto Slide on, the active item fills up as a countdown.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="slider_Dots_prev"><?php echo esc_html__("Thumbnail Preview On Pager Hover",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="slider_Dots_prev" name="slider_Dots_prev" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Dots_prev'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['slider_Dots_prev'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Shows a small picture of the slide when a visitor hovers over the pager (desktop only).', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <?php fwrsw_locked_order_row(); ?>


                                                <tr class="fwrsw-group"><th colspan="2"><span class="dashicons dashicons-controls-play" aria-hidden="true"></span><?php echo esc_html__( 'Autoplay', 'full-width-responsive-slider-wp' ); ?></th></tr>

                                                <tr>
                                                    <td class="label">
                                                        <label for="auto_slide"><?php echo esc_html__("Auto Slide",'full-width-responsive-slider-wp');?>  <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="auto_slide" name="auto_slide" class="select">
                                                            <option value=""><?php echo esc_html__("Select",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['auto_slide'])==1):?> selected="selected" <?php endif;?>  value="1" ><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php if(intval($settings['auto_slide'])==0):?> selected="selected" <?php endif;?>  value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>            
                                                        <p class="description"><?php echo esc_html__( 'Moves to the next slide automatically.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr id="auto_slide_interval_" style="display:none">
                                                    <td class="label">
                                                        <label for="auto_slide_interval"><?php echo esc_html__("Auto Slide Interval",'full-width-responsive-slider-wp');?> <span class="required">*</span></label>
                                                    </td>
                                                    <td class="value">
                                                        <input id="auto_slide_interval" value="<?php echo intval($settings['auto_slide_interval']); ?>" name="auto_slide_interval"  class="input-text" type="text">            
                                                        <p class="description"><?php echo esc_html__( 'Time each slide stays on screen, in milliseconds. 5000 = 5 seconds.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both;padding-top:5px"></div>
                                                    </td>
                                                </tr>

                                                <tr class="fwrsw-modern-only" id="pause_on_hover_row">
                                                    <td class="label">
                                                        <label for="pause_on_hover"><?php echo esc_html__("Pause On Hover",'full-width-responsive-slider-wp');?></label>
                                                    </td>
                                                    <td class="value">
                                                        <select id="pause_on_hover" name="pause_on_hover" class="select">
                                                            <option <?php selected( intval( $settings['pause_on_hover'] ), 1 ); ?> value="1"><?php echo esc_html__("Yes",'full-width-responsive-slider-wp');?></option>
                                                            <option <?php selected( intval( $settings['pause_on_hover'] ), 0 ); ?> value="0"><?php echo esc_html__("No",'full-width-responsive-slider-wp');?></option>
                                                        </select>
                                                        <p class="description"><?php echo esc_html__( 'Stops Auto Slide while the mouse is over the slider. It always pauses when the slider is off screen or a visitor is using the keyboard on it.', 'full-width-responsive-slider-wp' ); ?></p>
                                                        <div style="clear:both"></div>
                                                        <div></div>
                                                    </td>
                                                </tr>

                                                <tr class="fwrsw-save-row">
                                                    <td class="label">
                                                        
                                                        <?php wp_nonce_field('action_image_add_edit','add_edit_image_nonce'); ?>
                                                        <input type="submit"  name="btnsave" id="btnsave" value="<?php echo esc_attr__("Save Changes",'full-width-responsive-slider-wp');?>" class="button-primary">    

                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>                                    
                                    </div>

                                </form>
                                <script type="text/javascript">

                                    
                                    jQuery("#auto_slide").change(function(){
                                                   
                                       if(parseInt(this.value)==1){
                                           
                                          jQuery("#auto_slide_interval_").show();
                                       }
                                       else{
                                           
                                           jQuery("#auto_slide_interval_").hide();
                                       }
                                       
                                    });
                                    
                                    jQuery("#auto_slide").trigger('change');

                                    function fwrswToggleRows(){
                                        var isModern = jQuery("#slider_engine").val() === 'modern';
                                        var isAuto = parseInt(jQuery("#auto_slide").val(), 10) === 1;
                                        jQuery("#pause_on_hover_row").toggle(isModern && isAuto);
                                    }
                                    jQuery("#slider_engine, #auto_slide").on('change', fwrswToggleRows);
                                    fwrswToggleRows();
                                    
                                    jQuery(document).ready(function() {

                                            jQuery("#scrollersettiings").validate({
                                                    rules: {
                                                         
                                                        slider_Speed: {
                                                            required:true,
                                                            number:true,
                                                            maxlength:10
                                                        },
                                                        height: {
                                                            required:true,
                                                            number:true,
                                                            maxlength:4
                                                        },
                                                        height_tablets: {
                                                            required:true,
                                                            number:true,
                                                            maxlength:4
                                                        },
                                                        height_sphone: {
                                                            required:true,
                                                            number:true,
                                                            maxlength:4
                                                        },
                                                        ease:{
                                                            
                                                            required:true
                                                        },
                                                        slider_Drag: {
                                                            required:true
                                                        
                                                        },
                                                        slider_Dots: {
                                                            required:true, 
                                                        },
                                                        slider_Dots_prev: {
                                                            required:true, 
                                                        },
                                                        slider_Arrows:{
                                                            required:true 
                                                        },
                                                        auto_slide:{
                                                            required:true
                                                          
                                                        },
                                                        auto_slide_interval:{
                                                            
                                                            number:true,
                                                             required: {
                                                                    depends: function(element) {
                                                                      
                                                                      if(parseInt(jQuery("#auto_slide").val())==1){
                                                                          
                                                                          return true;
                                                                      }
                                                                      else{
                                                                          
                                                                          return false;
                                                                      }
                                                                      
                                                                    }
                                                              }
                                                        }
                                                        

                                                    },
                                                    errorClass: "image_error",
                                                    errorPlacement: function(error, element) {
                                                        error.appendTo( element.closest('td') );
                                                    } 


                                            })
                                    });

                                </script> 

                            </div>
                            <div id="postbox-container-1" class="postbox-container" >
                                <?php fwrsw_pro_card(); ?>

                        </div> 
                       <div class="clear"></div>
                    </div>                                              

                </div>  
            </div>      
        </div>



        <div class="clear"></div></div>  
    <?php
    } 
    

function fwrsw_responsive_full_width_slider_wp_media_management_func() {
    
	$action = 'gridview';
	global $wpdb;
	
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only list view parameters (action, sorting, search, paging); every state change below verifies its own nonce.
	if ( isset( $_GET['action'] ) && '' !== $_GET['action'] ) {
		$action = trim( sanitize_text_field( wp_unslash( $_GET['action'] ) ) );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	?>

        <?php
	if (strtolower ( $action ) == strtolower ( 'gridview' )) {
		
                if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_view_images' ) ) {

                    wp_die( esc_html__( 'Access Denied', 'full-width-responsive-slider-wp' ) );

                  } 

		$wpcurrentdir = dirname ( __FILE__ );
		$wpcurrentdir = str_replace ( "\\", "/", $wpcurrentdir );
		
		$uploads = wp_upload_dir ();
		$baseurl = $uploads ['baseurl'];
		$baseurl .= '/full-width-responsive-slider-wp/';
                $url = plugin_dir_url(__FILE__);  
		?> 

            <div id="modelMainDiv" style="display:none;z-index: 1000; border: medium none; margin: 0pt; padding: 0pt; width: 100%; height: 100%; top: 0pt; left: 0pt; background-color: rgb(0, 0, 0); opacity: 0.2; cursor: wait; position: fixed;filter:alpha(opacity=15)" ></div>
            <div id="LoaderDiv" style="display:none;z-index: 1000; border: medium none; margin: 0pt; padding: 0pt; width: 100%; height: 100%; top: 0pt; left: 0pt; background-color: rgb(0, 0, 0); opacity: 0.2; cursor: wait; position: fixed;filter:alpha(opacity=15)" ></div>
            <div id="ContainDiv" style="display:none;z-index: 1056; position: fixed; padding: 5px; margin: 0px; width: 30%; top: 40%; left: 35%; text-align: center; color: rgb(0, 0, 0); border: 1px solid #999999; background-color: rgb(255, 255, 255); cursor: wait;" >
              <img src="<?php echo esc_url( $url . 'images/loading.gif' ); ?>" />
               <h5 id="wait"><?php echo esc_html__('Please wait while uploading images...','full-width-responsive-slider-wp');?></h5>
            </div>
                
            <div class="wrap">
                
                <?php fwrsw_admin_header(); ?>
	        <?php
		$messages = get_option ( 'fwrsw_full_width_slider_msg' );
		$type = '';
		$message = '';
		if (isset ( $messages ['type'] ) and $messages ['type'] != "") {
			
			$type = $messages ['type'];
			$message = $messages ['message'];
		}
		
		 if(trim($type)=='err'){ echo "<div class='notice notice-error is-dismissible'><p>"; echo esc_html( $message ); echo "</p></div>";}
                 else if(trim($type)=='succ'){ echo "<div class='notice notice-success is-dismissible'><p>"; echo esc_html( $message ); echo "</p></div>";}
        
		
		update_option ( 'fwrsw_full_width_slider_msg', array () );
		?>

                  <div id="poststuff" >
                    <div id="post-body" class="metabox-holder columns-2">
                        <div style="" id="post-body-content" >
				<div class="icon32 icon32-posts-post" id="icon-edit">
					<br>
				</div>
				<h2>
					<?php echo esc_html__('Images','full-width-responsive-slider-wp');?><a class="button add-new-h2" href="admin.php?page=responsive_full_width_slider_wp_media_management&action=addedit"><?php echo esc_html__('Add New','full-width-responsive-slider-wp');?></a>
                                        &nbsp;&nbsp;
                                        <a class="massAdd button add-new-h2" href="javascript:void(0)"><?php echo esc_html__('Mass Add','full-width-responsive-slider-wp');?></a>
                                        &nbsp;&nbsp;
                                        <?php fwrsw_locked_new_slider_button(); ?>
				</h2>
				<br />

				<form method="POST"
					action="admin.php?page=responsive_full_width_slider_wp_media_management&action=deleteselected"
					id="posts-filter" onkeypress="return event.keyCode != 13;">
					<div class="alignleft actions">
						<select name="action_upper" id="action_upper">
							<option selected="selected" value="-1"><?php echo esc_html__('Bulk Actions','full-width-responsive-slider-wp');?></option>
							<option value="delete"><?php echo esc_html__('Delete','full-width-responsive-slider-wp');?></option>
						</select> <input type="submit" value="<?php echo esc_attr__('Apply','full-width-responsive-slider-wp');?>"
							class="button-secondary action" id="deleteselected"
							name="deleteselected" onclick="return confirmDelete_bulk();">
					</div>
                                      <?php
                                        

                                             // phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only sorting/search parameters for the list view.
                                             $order_by = 'id';
                                             if ( isset( $_GET['order_by'] ) ) {
                                                 $order_by = sanitize_key( wp_unslash( $_GET['order_by'] ) );
                                             }
                                             if ( ! in_array( $order_by, array( 'id', 'title', 'createdon' ), true ) ) {
                                                 $order_by = 'id';
                                             }

                                             $order_pos = 'asc';
                                             if ( isset( $_GET['order_pos'] ) && 'desc' === strtolower( sanitize_key( wp_unslash( $_GET['order_pos'] ) ) ) ) {
                                                 $order_pos = 'desc';
                                             }

                                             $seval = '';
                                             if ( isset( $_GET['search_term'] ) ) {
                                                 $seval = trim( sanitize_text_field( wp_unslash( $_GET['search_term'] ) ) );
                                             }
                                             // phpcs:enable WordPress.Security.NonceVerification.Recommended

                                             $setacrionpage = add_query_arg(
                                                 array(
                                                     'page'      => 'responsive_full_width_slider_wp_media_management',
                                                     'order_by'  => $order_by,
                                                     'order_pos' => $order_pos,
                                                 ),
                                                 admin_url( 'admin.php' )
                                             );

                                         ?>
					<br class="clear">
                                                    <?php
							global $wpdb;
                                                        $settings=get_option('fwrsw_full_width_settings'); 
							
							if (! is_array ( $settings )) {
								
								$fwrsw_full_width_slider_msg = array ();
								$fwrsw_full_width_slider_msg ['type'] = 'err';
								$fwrsw_full_width_slider_msg ['message'] = __('No such full width slider found.','full-width-responsive-slider-wp');
								update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
								fwrsw_admin_js_redirect( 'admin.php?page=responsive_full_width_slider_wp' );
								exit ();
							}
							
                                                        
                                                        // $order_by / $order_pos are whitelisted above (id|title|createdon, asc|desc).
                                                        $search_term = $seval;
                                                        $order_sql   = $order_by . ' ' . ( 'desc' === $order_pos ? 'DESC' : 'ASC' );

                                                        if ( '' !== $search_term ) {
                                                            $like      = '%' . $wpdb->esc_like( $search_term ) . '%';
                                                            $rowsCount = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}e_fw_slider WHERE id LIKE %s OR title LIKE %s", $like, $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table, admin list.
                                                        } else {
                                                            $like      = '';
                                                            $rowsCount = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}e_fw_slider" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table, admin list.
                                                        }
                                                                       
							?>
                                            
                                            <div style="padding-top:5px;padding-bottom:5px">
                                                <b><?php echo esc_html__( 'Search','full-width-responsive-slider-wp');?> : </b>
                                                  <input type="text" value="<?php echo esc_attr($seval);?>" id="search_term" name="search_term" data-base="<?php echo esc_url( $setacrionpage ); ?>">&nbsp;
                                                  <input type='button'  value='<?php echo esc_attr__( 'Search','full-width-responsive-slider-wp');?>' name='searchusrsubmit' class='button-primary' id='searchusrsubmit' onclick="SearchredirectTO();" >&nbsp;
                                                  <input type='button'  value='<?php echo esc_attr__( 'Reset Search','full-width-responsive-slider-wp');?>' name='searchreset' class='button-primary' id='searchreset' onclick="ResetSearch();" >
                                            </div>  
                                            <script type="text/javascript" >
                                               
                                                jQuery('#search_term').on("keyup", function(e) {
                                                       if (e.which == 13) {
                                                  
                                                           SearchredirectTO();
                                                       }
                                                  });   
                                             function SearchredirectTO(){
                                               var redirectto=jQuery('#search_term').data('base');
                                               var searchval=jQuery('#search_term').val();
                                               redirectto=redirectto+'&search_term='+jQuery.trim(encodeURIComponent(searchval));  
                                               window.location.href=redirectto;
                                             }
                                            function ResetSearch(){

                                                 var redirectto=jQuery('#search_term').data('base');
                                                 window.location.href=redirectto;
                                                 exit;
                                            }
                                            </script>            
                                             <div id="no-more-tables">
						<table cellspacing="0" id="gridTbl" class="table-bordered table-striped table-condensed cf wp-list-table widefat">
							<thead>
								<tr>
									<th class="manage-column column-cb check-column" scope="col"><input type="checkbox"></th>
									 <?php if($order_by=="id" and $order_pos=="asc"):?>
                                                                               
                                                                            <th><a href="<?php echo esc_url( fwrsw_sort_url( 'id', 'desc', $seval ) ); ?>"><?php echo esc_html__('Id','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/desc.png', __FILE__ ) ); ?>"/></a></th>
                                                                            <?php else:?>
                                                                                <?php if($order_by=="id"):?>
                                                                            <th><a href="<?php echo esc_url( fwrsw_sort_url( 'id', 'asc', $seval ) ); ?>"><?php echo esc_html__('Id','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/asc.png', __FILE__ ) ); ?>"/></a></th>
                                                                                <?php else:?>
                                                                                    <th><a href="<?php echo esc_url( fwrsw_sort_url( 'id', 'asc', $seval ) ); ?>"><?php echo esc_html__('Id','full-width-responsive-slider-wp');?></a></th>
                                                                                <?php endif;?>    
                                                                            <?php endif;?>  
                                                                        
                                                                        <?php if($order_by=="title" and $order_pos=="asc"):?>

                                                                             <th><a href="<?php echo esc_url( fwrsw_sort_url( 'title', 'desc', $seval ) ); ?>"><?php echo esc_html__('Title','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/desc.png', __FILE__ ) ); ?>"/></a></th>
                                                                        <?php else:?>
                                                                            <?php if($order_by=="title"):?>
                                                                        <th><a href="<?php echo esc_url( fwrsw_sort_url( 'title', 'asc', $seval ) ); ?>"><?php echo esc_html__('Title','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/asc.png', __FILE__ ) ); ?>"/></a></th>
                                                                            <?php else:?>
                                                                                <th><a href="<?php echo esc_url( fwrsw_sort_url( 'title', 'asc', $seval ) ); ?>"><?php echo esc_html__('Title','full-width-responsive-slider-wp');?></a></th>
                                                                            <?php endif;?>    
                                                                        <?php endif;?>  
									<th><span></span></th>
									 
								            
                                                                           
									  <?php if($order_by=="createdon" and $order_pos=="asc"):?>
                                                                               
                                                                            <th><a href="<?php echo esc_url( fwrsw_sort_url( 'createdon', 'desc', $seval ) ); ?>"><?php echo esc_html__('Published On','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/desc.png', __FILE__ ) ); ?>"/></a></th>
                                                                            <?php else:?>
                                                                                <?php if($order_by=="createdon"):?>
                                                                            <th><a href="<?php echo esc_url( fwrsw_sort_url( 'createdon', 'asc', $seval ) ); ?>"><?php echo esc_html__('Published On','full-width-responsive-slider-wp');?><img style="vertical-align:middle" src="<?php echo esc_url( plugins_url( '/images/asc.png', __FILE__ ) ); ?>"/></a></th>
                                                                                <?php else:?>
                                                                                    <th><a href="<?php echo esc_url( fwrsw_sort_url( 'createdon', 'asc', $seval ) ); ?>"><?php echo esc_html__('Published On','full-width-responsive-slider-wp');?></a></th>
                                                                                <?php endif;?>    
                                                                            <?php endif;?>  
								                         
									
									<th><span><?php echo esc_html__('Edit','full-width-responsive-slider-wp');?></span></th>
									<th><span><?php echo esc_html__('Delete','full-width-responsive-slider-wp');?></span></th>
								</tr>
							</thead>

							<tbody id="the-list">
                                                            <?php
								if ($rowsCount > 0) {
									
									global $wp_rewrite;
									$rows_per_page = 15;
									
									$current = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only paging.
									$pagination_args = array (
											'base' => @add_query_arg ( 'paged', '%#%' ),
											'format' => '',
											'total' => ceil ( $rowsCount / $rows_per_page ),
											'current' => $current,
											'show_all' => false,
											'type' => 'plain' 
									);
									
									$offset = ($current - 1) * $rows_per_page;
                                            
                                                                        if ( '' !== $search_term ) {
                                                                            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- $order_sql is built only from whitelisted values.
                                                                            $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider WHERE id LIKE %s OR title LIKE %s ORDER BY {$order_sql} LIMIT %d, %d", $like, $like, $offset, $rows_per_page ), ARRAY_A );
                                                                        } else {
                                                                            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- $order_sql is built only from whitelisted values.
                                                                            $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider ORDER BY {$order_sql} LIMIT %d, %d", $offset, $rows_per_page ), ARRAY_A );
                                                                        }
									$delRecNonce = wp_create_nonce('delete_image');
									foreach($rows as $row) {
										
										
										$id = $row ['id'];
										$editlink = "admin.php?page=responsive_full_width_slider_wp_media_management&action=addedit&id=$id";
										$deletelink = "admin.php?page=responsive_full_width_slider_wp_media_management&action=delete&id=$id&nonce=$delRecNonce";
										
										$outputimgmain = $baseurl . $row ['image_name'].'?rand=' . wp_rand( 0, 5000 );
										?>
                                                                        <tr valign="top">
                                                                            <td class="alignCenter check-column" data-title="Select Record"><input
                                                                                    type="checkbox" value="<?php echo intval( $row['id'] ); ?>"
                                                                                    name="thumbnails[]"></td>
                                                                            <td data-title="<?php echo esc_attr__('Id','full-width-responsive-slider-wp');?>" class="alignCenter"><?php echo intval($row['id']); ?></td>
                                                                            <td data-title="<?php echo esc_attr__('Title','full-width-responsive-slider-wp');?>" class="alignCenter">
                                                                               <div>
                                                                                            <strong><?php echo esc_html($row['title']); ?></strong>
                                                                                    </div>
                                                                            </td>
                                                                            <td class="alignCenter"><img src="<?php echo esc_url($outputimgmain); ?>" style="width: 100px" height="100px" /></td>
                                                                            
                                                                            <td data-title="<?php echo esc_attr__('Published On','full-width-responsive-slider-wp');?>" class="alignCenter"><?php echo esc_html($row['createdon']); ?></td>
                                                                            <td data-title="<?php echo esc_attr__('Edit','full-width-responsive-slider-wp');?>" class="alignCenter"><strong><a href='<?php echo esc_url($editlink); ?>' title="<?php echo esc_attr__('Edit','full-width-responsive-slider-wp');?>"><?php echo esc_html__('Edit','full-width-responsive-slider-wp');?></a></strong></td>
                                                                            <td data-title="<?php echo esc_attr__('Delete','full-width-responsive-slider-wp');?>" class="alignCenter"><strong><a href='<?php echo esc_url($deletelink); ?>' onclick="return confirmDelete();" title="<?php echo esc_attr__('Delete','full-width-responsive-slider-wp');?>"><?php echo esc_html__('Delete','full-width-responsive-slider-wp');?></a> </strong></td>
                                                                    </tr>
                                                                    <?php
                                                                            }
                                                                    } else {
                                                                            ?>
                                                                    <tr valign="top" class=""
                                                                            id="">
                                                                            <td colspan="9" data-title="<?php echo esc_attr__('No Records','full-width-responsive-slider-wp');?>" align="center"><?php if ( '' === $search_term ) { fwrsw_empty_state(); } else { ?><strong><?php echo esc_html__('No Images','full-width-responsive-slider-wp');?></strong><?php } ?></td>
                                                                    </tr>
                                                                 <?php
								}
								?>      
                                                        </tbody>
						</table>
					</div>
                                         <?php
                                            if ($rowsCount > 0) {
                                                    echo "<div class='pagination' style='padding-top:10px'>";
                                                    echo wp_kses_post( paginate_links( $pagination_args ) );
                                                    echo "</div>";
                                            }
                                            ?>
                                         <br />
					<div class="alignleft actions">
						<select name="action" id="action_bottom">
							<option selected="selected" value="-1"><?php echo esc_html__('Bulk Actions','full-width-responsive-slider-wp');?></option>
							<option value="delete"><?php echo esc_html__('Delete','full-width-responsive-slider-wp');?></option>
						</select> 
                                               <?php wp_nonce_field('action_settings_mass_delete', 'mass_delete_nonce'); ?>
                                                <input type="submit" value="<?php echo esc_attr__('Apply','full-width-responsive-slider-wp');?>"
							class="button-secondary action" id="deleteselected"
							name="deleteselected" onclick="return confirmDelete_bulk();">
					</div>

				</form>
				<script type="text/JavaScript">

                                        function  confirmDelete_bulk(){
                                                        var topval=document.getElementById("action_bottom").value;
                                                        var bottomVal=document.getElementById("action_upper").value;

                                                        if(topval=='delete' || bottomVal=='delete'){


                                                            var agree=confirm("<?php echo esc_js( __('Are you sure you want to delete selected image ?','full-width-responsive-slider-wp') );?>");
                                                            if (agree)
                                                                return true ;
                                                            else
                                                                return false;
                                                        }
                                                 }

                                        function  confirmDelete(){
                                         var agree=confirm("<?php echo esc_js( __('Are you sure you want to delete this image ?','full-width-responsive-slider-wp') );?>");
                                         if (agree)
                                             return true ;
                                        else
                                            return false;
                                        }
                             </script>
                             
                             <script>
                                    
                                    var nonce_sec='<?php echo esc_js( wp_create_nonce( 'thumbnail-mass-image' ) ); ?>';
                                    jQuery(document).ready(function() {
                                           //uploading files variable
                                           var custom_file_frame;
                                           jQuery(".massAdd").click(function(event) {
                                              var slider_id=jQuery(this).attr('id'); 
                                              event.preventDefault();
                                              //If the frame already exists, reopen it
                                              if (typeof(custom_file_frame)!=="undefined") {
                                                 custom_file_frame.close();
                                              }

                                              //Create WP media frame.
                                              custom_file_frame = wp.media.frames.customHeader = wp.media({
                                                 //Title of media manager frame
                                                 title: "<?php echo esc_js( __("WP Media Uploader",'full-width-responsive-slider-wp') );?>",
                                                 library: {
                                                    type: 'image'
                                                 },
                                                 button: {
                                                    //Button text
                                                    text: "<?php echo esc_js( __("Set Image",'full-width-responsive-slider-wp') );?>"
                                                 },
                                                 //Do not allow multiple files, if you want multiple, set true
                                                 multiple: true
                                              });

                                              //callback for selected image

                                              custom_file_frame.on('select', function() {


                                                    jQuery("#modelMainDiv").show();
                                                    jQuery("#LoaderDiv").show();
                                                    jQuery("#ContainDiv").show();
                                                    var selection = custom_file_frame.state().get('selection');
                                                    selection.map(function(attachment) {

                                                        attachment = attachment.toJSON();
                                                        var validExtensions=new Array();
                                                        validExtensions[0]='jpg';
                                                        validExtensions[1]='jpeg';
                                                        validExtensions[2]='png';
                                                        validExtensions[3]='gif';
                                                        validExtensions[4]='webp';


                                                        var inarr=parseInt(jQuery.inArray( attachment.subtype, validExtensions));

                                                        if(inarr>=0 && attachment.type.toLowerCase()=='image' ){

                                                              var titleTouse="";
                                                              var imageDescriptionTouse="";

                                                              if(jQuery.trim(attachment.title)!=''){

                                                                 titleTouse=jQuery.trim(attachment.title); 
                                                              }  
                                                              else if(jQuery.trim(attachment.caption)!=''){

                                                                 titleTouse=jQuery.trim(attachment.caption);  
                                                              }

                                                              if(jQuery.trim(attachment.description)!=''){

                                                                 imageDescriptionTouse=jQuery.trim(attachment.description); 
                                                              }  
                                                              else if(jQuery.trim(attachment.caption)!=''){

                                                                 imageDescriptionTouse=jQuery.trim(attachment.caption);  
                                                              }

                                                              var data = {
                                                                        imagetitle:titleTouse,
                                                                        image_description: imageDescriptionTouse,
                                                                        attachment_id:attachment.id,
                                                                        slider_id:slider_id,
                                                                        action: 'mass_upload_wrsw',
                                                                        thumbnail_security:nonce_sec
                                                                    };

                                                                url='admin.php?page=responsive_full_width_slider_wp&action=mass_upload_wrsw';
                                                                jQuery.ajax({
                                                                      type: 'POST',
                                                                      url: ajaxurl,
                                                                      data: data,
                                                                      success: function(result) {
                                                                          if(result.isOk == false)
                                                                              alert(result.message);
                                                                      },
                                                                      dataType:'html'
                                                                      
                                                                    });


                                                        }  

                                                    });

                                                    jQuery("#modelMainDiv").hide();
                                                    jQuery("#LoaderDiv").hide();
                                                    jQuery("#ContainDiv").hide();

                                                });
                                                
                                                 custom_file_frame.on('close', function() {
                                                     window.location.reload();
                                                  });
                                                
                                              //Open modal
                                              custom_file_frame.open();
                                           });
                                        })
                                    </script>  
                        </div>
                        <div id="postbox-container-1" class="postbox-container" >
                                <?php fwrsw_pro_card(); ?>

                        </div>
                        <br class="clear">
			</div>
			<div style="clear: both;"></div>
                    <?php $url = plugin_dir_url(__FILE__); ?>


                </div>
		<h3><?php echo esc_html__('To print this full width slider into WordPress Post/Page use below code','full-width-responsive-slider-wp');?></h3>
		<input type="text"
			value='[fwrsw_print_responsive_full_width_slider_wp] '
			style="width: 400px; height: 30px"
			onclick="this.focus(); this.select()" />
		<div class="clear"></div>
		<h3><?php echo esc_html__('To print this full width slider into WordPress theme/template PHP files use below code','full-width-responsive-slider-wp');?></h3>
                <?php
		$shortcode = '[fwrsw_print_responsive_full_width_slider_wp]';
		?>
                <input type="text"
			value="&lt;?php echo do_shortcode('<?php echo esc_attr( $shortcode ); ?>'); ?&gt;"
			style="width: 400px; height: 30px"
			onclick="this.focus(); this.select()" />
            </div>    
		<div class="clear"></div>
    <?php
                
	} else if (strtolower ( $action ) == strtolower ( 'addedit' )) {
		$url = plugin_dir_url ( __FILE__ );
		$vNonce = wp_create_nonce('vNonce');
		
		if (isset ( $_POST ['btnsave'] )) {
			
                       if (!check_admin_referer('action_image_add_edit', 'add_edit_image_nonce')) {

                            wp_die('Security check fail');
                        }
			$uploads = wp_upload_dir ();
			$baseDir = $uploads ['basedir'];
			$baseDir = str_replace ( "\\", "/", $baseDir );
			$pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';
			
                            
                        $HdnMediaSelection = isset( $_POST['HdnMediaSelection_image'] ) ? trim( esc_url_raw( wp_unslash( $_POST['HdnMediaSelection_image'] ) ) ) : '';
			$title             = isset( $_POST['title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['title'] ) ) ) : '';
			$image_description = isset( $_POST['image_description'] ) ? trim( htmlentities( sanitize_textarea_field( wp_unslash( $_POST['image_description'] ) ), ENT_QUOTES ) ) : '';
			
               	
			
			$title = str_replace("'","’",$title);
			$title = str_replace('"', '&quot;', $title);
			
			
			
			
			$location = "admin.php?page=responsive_full_width_slider_wp_media_management";
				// edit save
			if (isset ( $_POST ['imageid'] )) {
				
                               if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_edit_image' ) ) {

                                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                                    $fwrsw_full_width_slider_msg = array ();
                                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                                    fwrsw_admin_js_redirect( $location );     
                                    exit;   

                                }
                                
				try {
						
						$imgidEdit = absint( wp_unslash( $_POST['imageid'] ) );
						$myrow     = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider WHERE id = %d", $imgidEdit ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.

						if ( ! is_object( $myrow ) ) {
							throw new Exception( 'Slide not found' );
						}

						// Keep the current image unless a different one was picked in the media library.
						$imagename        = $myrow->image_name;
						$new_selection    = ( '' !== $HdnMediaSelection && $HdnMediaSelection !== (string) $myrow->HdnMediaSelection );
						$current_missing  = ( '' === (string) $myrow->image_name || ! file_exists( $pathToImagesFolder . '/' . $myrow->image_name ) );

						if ( '' !== $HdnMediaSelection && ( $new_selection || $current_missing ) ) {
							$pInfo         = pathinfo( $HdnMediaSelection );
							$ext           = isset( $pInfo['extension'] ) ? strtolower( preg_replace( '/[^a-zA-Z0-9]/', '', $pInfo['extension'] ) ) : 'jpg';
							$new_name      = uniqid( 'img_' ) . '.' . $ext;
							$imageUploadTo = $pathToImagesFolder . '/' . $new_name;

							@copy( $HdnMediaSelection, $imageUploadTo );
							if ( ! file_exists( $imageUploadTo ) ) {
								fwrsw_save_image_remote( $HdnMediaSelection, $imageUploadTo );
							}

							// Only swap (and remove the old file) once the new image is safely in place.
							if ( file_exists( $imageUploadTo ) && filesize( $imageUploadTo ) > 0 ) {
								if ( '' !== (string) $myrow->image_name && $myrow->image_name !== $new_name ) {
									wp_delete_file( $pathToImagesFolder . '/' . $myrow->image_name );
								}
								$imagename = $new_name;
							} else {
								wp_delete_file( $imageUploadTo );
								$HdnMediaSelection = (string) $myrow->HdnMediaSelection;
							}
						} elseif ( '' === $HdnMediaSelection ) {
							$HdnMediaSelection = (string) $myrow->HdnMediaSelection;
						}

						$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
							$wpdb->prefix . 'e_fw_slider',
							array(
								'title'             => $title,
								'image_name'        => $imagename,
								'image_description' => $image_description,
								'HdnMediaSelection' => $HdnMediaSelection,
							),
							array( 'id' => $imgidEdit ),
							array( '%s', '%s', '%s', '%s' ),
							array( '%d' )
						);
						fwrsw_save_slide_link( $imgidEdit );
							
                                                $fwrsw_full_width_slider_msg = array ();
						$fwrsw_full_width_slider_msg ['type'] = 'succ';
						$fwrsw_full_width_slider_msg ['message'] = __('Image updated successfully.','full-width-responsive-slider-wp');
						update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                                                
					} catch ( Exception $e ) {
							
						$fwrsw_full_width_slider_msg = array ();
										$fwrsw_full_width_slider_msg ['type'] = 'err';
										$fwrsw_full_width_slider_msg ['message'] = __('Error while adding image','full-width-responsive-slider-wp');
						update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
						}

				
				
			} else {
				
                               if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {

                                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                                    $fwrsw_full_width_slider_msg = array ();
                                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                                    fwrsw_admin_js_redirect( $location );     
                                    exit;   

                                }
                                
				$createdOn = current_time( 'mysql' );
				
				try {
					
					if ( '' !== $HdnMediaSelection ) {
						$pInfo = pathinfo ( $HdnMediaSelection );
						$ext = $pInfo ['extension'];
						$imagename = uniqid("img_").".". $ext;
						$imageUploadTo = $pathToImagesFolder . '/' . $imagename;
						
                                                @copy ( $HdnMediaSelection, $imageUploadTo );
                                                if(!file_exists($imageUploadTo)){
                                                 fwrsw_save_image_remote($HdnMediaSelection,$imageUploadTo);
                                                }
					}
					
					$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
						$wpdb->prefix . 'e_fw_slider',
						array(
							'title'             => $title,
							'image_name'        => isset( $imagename ) ? $imagename : '',
							'image_description' => $image_description,
							'HdnMediaSelection' => $HdnMediaSelection,
							'createdon'         => $createdOn,
						),
						array( '%s', '%s', '%s', '%s', '%s' )
					);
					fwrsw_save_slide_link( (int) $wpdb->insert_id );
					
					$fwrsw_full_width_slider_msg = array ();
					$fwrsw_full_width_slider_msg ['type'] = 'succ';
					$fwrsw_full_width_slider_msg ['message'] = __('New image added successfully.','full-width-responsive-slider-wp');
					update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
				} 
                                catch ( Exception $e ) {
					
					$fwrsw_full_width_slider_msg = array ();
					$fwrsw_full_width_slider_msg ['type'] = 'err';
					$fwrsw_full_width_slider_msg ['message'] = __('Error while adding image','full-width-responsive-slider-wp');
					update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
				}
				
				
			}
                       
                          
                       
                   
                   

                    
                    fwrsw_admin_js_redirect( $location );
                    exit ();
                   
                   
		} else {
			
			$uploads = wp_upload_dir ();
			$baseurl = $uploads ['baseurl'];
			$baseurl .= '/full-width-responsive-slider-wp/';
			?>
         <div style="float: left; width: 100%;">
	       <div class="wrap">
                
                <?php fwrsw_admin_header(); ?>
	    	<?php
		    	if ( isset( $_GET['id'] ) && absint( wp_unslash( $_GET['id'] ) ) > 0 ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only edit form.
				
                               if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_edit_image' ) ) {

                                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                                    $fwrsw_full_width_slider_msg = array ();
                                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                                    fwrsw_admin_js_redirect( $location );     
                                    exit;   

                                }
                                
				$id    = absint( wp_unslash( $_GET['id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only edit form.
				$myrow = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
				
				if (is_object ( $myrow )) {
				
                
					// Raw values here; each one is escaped where it is printed.
					$title                   = (string) $myrow->title;
					$image_name              = (string) $myrow->image_name;
					$image_description       = html_entity_decode( wp_strip_all_tags( (string) $myrow->image_description ), ENT_QUOTES, 'UTF-8' );
					$slider_id               = intval( $myrow->slider_id );
					$HdnMediaSelection_image = (string) $myrow->HdnMediaSelection;
                                        $link_url     = isset( $myrow->link_url ) ? $myrow->link_url : '';
                                        $link_new_tab = isset( $myrow->link_new_tab ) ? intval( $myrow->link_new_tab ) : 0;
					
					
					
				}
				?>
	         <h2><?php echo esc_html__('Update Image','full-width-responsive-slider-wp');?></h2><?php
			} else {
				
                            
                              if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {

                                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                                    $fwrsw_full_width_slider_msg = array ();
                                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                                    fwrsw_admin_js_redirect( $location );     
                                    exit;   

                                }
                                
				$title = '';
                                $image_name = '';
                                $image_description = '';
                                $HdnMediaSelection_image='';
                                $link_url = '';
                                $link_new_tab = 0;
                               
                                
				?>
                 <h2><?php echo esc_html__('Add Image','full-width-responsive-slider-wp');?></h2>
                   <?php } ?>
                   <br />
					<div id="poststuff">
						<div id="post-body" class="metabox-holder columns-2">
							<div id="post-body-content">
                                                            
                                                                    
                                                                   <form method="post" action="" id="addimage_" name="addimage_" enctype="multipart/form-data" >
                                                                    
                                                                    	 <div class="stuffbox" id="image_info" style="width: 100%;">
										<h3>
											<label for="link_name"><?php echo esc_html__('Image Information','full-width-responsive-slider-wp');?></label>
										</h3>
										<div class="inside" id="fileuploaddiv">
                                                                                <?php if ($image_name != "") { ?>
                                                                                        <div>
												<b><?php echo esc_html__('Current Image','full-width-responsive-slider-wp');?> : </b>
												<br/>
												<img id="img_disp_img" name="img_disp_img"
													src="<?php echo esc_url($baseurl . $image_name); ?>" />
											</div>
                                                                                <?php }else{ ?>      
                                                                                            <img
												src="<?php echo esc_url( plugins_url( '/images/no-image-selected.png', __FILE__ ) ); ?>"
												id="img_disp_img" name="img_disp_img" />
                                                           
                                                                                     <?php } ?>
                                                                                         <img
												src="<?php echo esc_url( plugins_url( '/images/ajax-loader.gif', __FILE__ ) ); ?>"
												style="display: none" id="loading_img" name="loading_img" />
											<div style="clear: both"></div>
											<div></div>
											<div class="uploader">
												
												<div style="clear: both; margin-top: 15px;"></div>
                                                                                                        <a
													href="javascript:;" class="niks_media" id="myMediaUploader_image"><b><?php echo esc_html__('Click Here to upload Image','full-width-responsive-slider-wp');?></b></a>
                                                                                                    <br /> <br />
												<div>
                                                                                                 <input id="HdnMediaSelection_image" name="HdnMediaSelection_image" type="hidden" value="<?php echo esc_attr( $HdnMediaSelection_image ); ?>" />
												</div>
												<div style="clear: both"></div>
												<div></div>
												<div style="clear: both"></div>

												<br />
											</div>
                                                                                </div>
                                                                            
                                                                            <script>
                                                                                 //uploading files variable
                                                                                 
                                                                                  var custom_file_frame;
                                                                                  jQuery("#myMediaUploader_image").click(function(event) {
                                                                                    event.preventDefault();
                                                                                            //If the frame already exists, reopen it
                                                                                   if (typeof (custom_file_frame) !== "undefined") {
                                                                                    custom_file_frame.close();
                                                                                    }

                                                                                    //Create WP media frame.
                                                                                    custom_file_frame = wp.media.frames.customHeader = wp.media({
                                                                                    //Title of media manager frame
                                                                                    title: "WP Media Uploader",
                                                                                            library: {
                                                                                            type: 'image'
                                                                                            },
                                                                                            button: {
                                                                                            //Button text
                                                                                            text: "Set Image"
                                                                                            },
                                                                                            //Do not allow multiple files, if you want multiple, set true
                                                                                            multiple: false
                                                                                    });
                                                                                            //callback for selected image
                                                                                            custom_file_frame.on('select', function() {

                                                                                        var attachment = custom_file_frame.state().get('selection').first().toJSON();
                                                                                        var validExtensions = new Array();
                                                                                         validExtensions[0]='jpg';
                                                                                          validExtensions[1]='jpeg';
                                                                                          validExtensions[2]='png';
                                                                                          validExtensions[3]='gif';
                                                                                          validExtensions[4]='webp';

                                                                                       
                                                                                        var inarr = parseInt(jQuery.inArray(attachment.subtype, validExtensions));
                                                                                          if (inarr >= 0 && attachment.type.toLowerCase() == 'image'){

                                                                                            var titleTouse = "";
                                                                                            var imageDescriptionTouse = "";
                                                                                             if (jQuery.trim(attachment.title) != ''){

                                                                                                 titleTouse = jQuery.trim(attachment.title);
                                                                                            }
                                                                                            else if (jQuery.trim(attachment.caption) != ''){

                                                                                                titleTouse = jQuery.trim(attachment.caption);
                                                                                            }

                                                                                            if (jQuery.trim(attachment.description) != ''){

                                                                                               imageDescriptionTouse = jQuery.trim(attachment.description);
                                                                                            }
                                                                                            else if (jQuery.trim(attachment.caption) != ''){

                                                                                            imageDescriptionTouse = jQuery.trim(attachment.caption);
                                                                                            }

                                                                                            jQuery("#addimage_ #title").val(titleTouse);
                                                                                          
                                                                                            if (attachment.id != ''){

                                                                                                      jQuery("#HdnMediaSelection_image").val(attachment.url);
                                                                                                      jQuery("#img_disp_img").attr('src', attachment.url);

                                                                                                }

                                                                                            }
                                                                                            else{

                                                                                              alert("<?php echo esc_js( __('Invalid image selection.','full-width-responsive-slider-wp') );?>");
                                                                                            }
                                                                                            //do something with attachment variable, for example attachment.filename
                                                                                            //Object:
                                                                                            //attachment.alt - image alt
                                                                                            //attachment.author - author id
                                                                                            //attachment.caption
                                                                                            //attachment.dateFormatted - date of image uploaded
                                                                                            //attachment.description
                                                                                            //attachment.editLink - edit link of media
                                                                                            //attachment.filename
                                                                                            //attachment.height
                                                                                            //attachment.icon - don't know WTF?))
                                                                                            //attachment.id - id of attachment
                                                                                            //attachment.link - public link of attachment, for example ""http://site.com/?attachment_id=115""
                                                                                            //attachment.menuOrder
                                                                                            //attachment.mime - mime type, for example image/jpeg"
                                                                                            //attachment.name - name of attachment file, for example "my-image"
                                                                                            //attachment.status - usual is "inherit"
                                                                                            //attachment.subtype - "jpeg" if is "jpg"
                                                                                            //attachment.title
                                                                                            //attachment.type - "image"
                                                                                            //attachment.uploadedTo
                                                                                            //attachment.url - http url of image, for example "http://site.com/wp-content/uploads/2012/12/my-image.jpg"
                                                                                            //attachment.width
                                                                                            });
                                                                                            //Open modal
                                                                                            custom_file_frame.open();
                                                                                      });
                                                                                    
                                                                                 </script>
                                                                        </div>
                                                                
                                                                        <div class="stuffbox" id="namediv" style="width: 100%">
										<h3>
											<label for="link_name"><?php echo esc_html__('Image Title','full-width-responsive-slider-wp');?> 
											</label>
										</h3>
										<div class="inside">
											<div>
												<input type="text" id="title" size="30" name="title" value="<?php echo esc_attr( $title ); ?>">
											</div>
											<div style="clear: both"></div>
											<div></div>
											<div style="clear: both"></div>
										</div>
									</div>
									
                                                                       
                                                                       <div class="stuffbox" id="namediv" style="width:100%">
                                                                            <h3><label for="link_name"><?php echo esc_html__('Description','full-width-responsive-slider-wp'); ?></label></h3>
                                                                            <div class="inside">
                                                                                <textarea cols="90" style="width:100%" rows="6" id="image_description" name="image_description"><?php echo esc_textarea( $image_description ); ?></textarea>
                                                                                <div style="clear:both"></div>
                                                                                <div></div>
                                                                                <div style="clear:both"></div>
                                                                                <p><?php esc_html_e('Two three lines summary','full-width-responsive-slider-wp'); ?></p>
                                                                            </div>
                                                                        </div>

                                                                        <?php fwrsw_slide_link_fields( isset( $link_url ) ? $link_url : '', isset( $link_new_tab ) ? $link_new_tab : 0 ); ?>
                                                                        <?php fwrsw_locked_cta_fields(); ?>

									
                                                                        <?php if ( isset( $_GET['id'] ) && absint( wp_unslash( $_GET['id'] ) ) > 0 ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only edit form. ?>  
										 <input type="hidden" name="imageid" id="imageid" value="<?php echo absint( wp_unslash( $_GET['id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only edit form. ?>">
                                                                         <?php
										}
										?>
                                                                            <?php wp_nonce_field('action_image_add_edit', 'add_edit_image_nonce'); ?>      
                                                                            <input type="submit"
										onclick="" name="btnsave" id="btnsave" value="<?php echo esc_attr__('Save Changes','full-width-responsive-slider-wp');?>"
										class="button-primary">&nbsp;&nbsp;<input type="button"
										name="cancle" id="cancle" value="<?php echo esc_attr__('Cancel','full-width-responsive-slider-wp');?>"
										class="button-primary"
										onclick="location.href = 'admin.php?page=responsive_full_width_slider_wp_media_management'">

								</form>
                                                                   
								<script type="text/javascript">

                                                                    
                                                                    jQuery(document).ready(function() {

                                                                     jQuery.validator.setDefaults({ 
                                                                         ignore: [],
                                                                         // any other default options and/or rules
                                                                     });

                                                                     
                                                                         
                                                                         
                                                                           jQuery("#addimage_").validate({
                                                                            rules: {
                                                                             HdnMediaSelection_image:{
                                                                               required: <?php echo ( isset( $image_name ) && '' !== $image_name ) ? 'false' : 'true'; ?>
                                                                             },
                                                                             title:{
                                                                               maxlength:200  
                                                                             }
                                                                             
                                                                           
                                                                             
                                                                            
                                                                            
                                                                           
                                                                            },
                                                                             errorClass: "image_error",
                                                                             errorPlacement: function(error, element) {
                                                                             error.appendTo(element.parent().next().next());
                                                                             }, messages: {
                                                                                 HdnMediaSelection_image: "<?php echo esc_js( __( "Please select a slide image.", "full-width-responsive-slider-wp" ) ); ?>",

                                                                             }

                                                                         })
                                                                           
                                                                           
                                                                         
                                                                     });
                                                                     
                                                                   
                                                                 </script>

							</div>
                                                        <div id="postbox-container-1" class="postbox-container" >
                                <?php fwrsw_pro_card(); ?>
					      </div> 
						</div>
					</div>
				</div>
			</div>
<?php
		}
	} else if (strtolower ( $action ) == strtolower ( 'delete' )) {
		
             $retrieved_nonce = '';

              if ( isset( $_GET['nonce'] ) && '' !== $_GET['nonce'] ) {

                  $retrieved_nonce = sanitize_text_field( wp_unslash( $_GET['nonce'] ) );

              }
              if (!wp_verify_nonce($retrieved_nonce, 'delete_image' ) ){


                  wp_die('Security check fail'); 
              }

               if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_delete_image' ) ) {

                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                    $fwrsw_full_width_slider_msg = array ();
                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                    fwrsw_admin_js_redirect( $location );     
                    exit;   

                }

		$uploads = wp_upload_dir ();
		$baseDir = $uploads ['basedir'];
		$baseDir = str_replace ( "\\", "/", $baseDir );
		$pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';
		
		
		
		$location = "admin.php?page=responsive_full_width_slider_wp_media_management";
		$deleteId = isset( $_GET['id'] ) ? absint( wp_unslash( $_GET['id'] ) ) : 0;
		
		try {
			
			$myrow = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider WHERE id = %d", $deleteId ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
			
			if (is_object ( $myrow )) {
				
                             
				$image_name = $myrow->image_name;
				$wpcurrentdir = dirname ( __FILE__ );
				$wpcurrentdir = str_replace ( "\\", "/", $wpcurrentdir );
				$imagetoDel = $pathToImagesFolder . '/' . $image_name;
                                $pInfo = pathinfo ( $myrow->HdnMediaSelection );
                                $pInfo2 = pathinfo ( $imagetoDel );
                                $ext = $pInfo2 ['extension'];
						
				wp_delete_file( $imagetoDel );

				$wpdb->delete( $wpdb->prefix . 'e_fw_slider', array( 'id' => $deleteId ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
				
				$fwrsw_full_width_slider_msg = array ();
				$fwrsw_full_width_slider_msg ['type'] = 'succ';
				$fwrsw_full_width_slider_msg ['message'] =  __('Image deleted successfully.','full-width-responsive-slider-wp');
				update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
			}
		} 
                catch ( Exception $e ) {
			
			$fwrsw_full_width_slider_msg = array ();
			$fwrsw_full_width_slider_msg ['type'] = 'err';
			$fwrsw_full_width_slider_msg ['message'] =  __('Error while deleting image.','full-width-responsive-slider-wp');
			update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
		}
		
		fwrsw_admin_js_redirect( $location );
		exit ();
	} else if (strtolower ( $action ) == strtolower ( 'deleteselected' )) {
		
                if(!check_admin_referer('action_settings_mass_delete','mass_delete_nonce')){

                        wp_die('Security check fail'); 
                  }

                 if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_delete_image' ) ) {

                    $location='admin.php?page=responsive_full_width_slider_wp_media_management';
                    $fwrsw_full_width_slider_msg = array ();
                    $fwrsw_full_width_slider_msg ['type'] = 'err';
                    $fwrsw_full_width_slider_msg ['message'] =  __('Access Denied. Please contact your administrator.','full-width-responsive-slider-wp');
                    update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
                    fwrsw_admin_js_redirect( $location );     
                    exit;   

                }
		
		$location = "admin.php?page=responsive_full_width_slider_wp_media_management";
		
		$bulk_action       = isset( $_POST['action'] ) ? sanitize_text_field( wp_unslash( $_POST['action'] ) ) : '';
		$bulk_action_upper = isset( $_POST['action_upper'] ) ? sanitize_text_field( wp_unslash( $_POST['action_upper'] ) ) : '';
		if ( isset( $_POST['deleteselected'] ) && ( 'delete' === $bulk_action || 'delete' === $bulk_action_upper ) ) {
			
			$uploads = wp_upload_dir ();
			$baseDir = $uploads ['basedir'];
			$baseDir = str_replace ( "\\", "/", $baseDir );
			$pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';
			
			$deleteto = isset( $_POST['thumbnails'] ) ? array_filter( array_map( 'intval', (array) wp_unslash( $_POST['thumbnails'] ) ) ) : array();
			$deleteto = array_filter( $deleteto, function ( $id ) { return $id > 0; } );
			if ( count( $deleteto ) > 0 ) {
				
				try {
					
					foreach ( $deleteto as $img ) {
						
                                                $img=intval($img);
						$myrow = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}e_fw_slider WHERE id = %d", $img ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
                                                
                                             
						
						if (is_object ( $myrow )) {
							
							$image_name = $myrow->image_name ;
							$wpcurrentdir = dirname ( __FILE__ );
							$wpcurrentdir = str_replace ( "\\", "/", $wpcurrentdir );
							$imagetoDel = $pathToImagesFolder . '/' . $image_name;
							
                                                        $pInfo = pathinfo ( $myrow->HdnMediaSelection );
                                                        $pInfo2 = pathinfo ( $imagetoDel );
                                                        $ext = $pInfo2 ['extension'];
							
                                                        wp_delete_file( $imagetoDel );

							$wpdb->delete( $wpdb->prefix . 'e_fw_slider', array( 'id' => $img ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.
							
							$fwrsw_full_width_slider_msg = array ();
							$fwrsw_full_width_slider_msg ['type'] = 'succ';
							$fwrsw_full_width_slider_msg ['message'] = __('selected images deleted successfully.','full-width-responsive-slider-wp');
							update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
						}
					}
				} catch ( Exception $e ) {
					
					$fwrsw_full_width_slider_msg = array ();
					$fwrsw_full_width_slider_msg ['type'] = 'err';
					$fwrsw_full_width_slider_msg ['message'] = __('Error while deleting images.','full-width-responsive-slider-wp');
					update_option ( 'fwrsw_full_width_slider_msg', $fwrsw_full_width_slider_msg );
				}
				
				fwrsw_admin_js_redirect( $location );
				exit ();
			} else {
				
				fwrsw_admin_js_redirect( $location );
				exit ();
			}
		} else {
			
			fwrsw_admin_js_redirect( $location );
			exit ();
		}
	}
}


function fwrsw_responsive_full_width_slider_wp_media_preview_func(){

       if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_preview' ) ) {

           wp_die( esc_html__( 'Access Denied', 'full-width-responsive-slider-wp' ) );

         }

        if ( fwrsw_engine() === 'modern' ) {
            fwrsw_modern_preview_page();
            return;
        }

        global $wpdb;
        $settings=get_option('fwrsw_full_width_settings');
        $slider_id_print=1;
        $wpcurrentdir=dirname(__FILE__);
        $wpcurrentdir=str_replace("\\","/",$wpcurrentdir);
        $url = plugin_dir_url(__FILE__);
        
        $uploads = wp_upload_dir ();
        $baseDir = $uploads ['basedir'];
        $baseDir = str_replace ( "\\", "/", $baseDir );
        $pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';

        $baseurl=$uploads['baseurl'];
        $baseurl.='/full-width-responsive-slider-wp/';
        $rand=uniqid('fwrsw_');
    ?>

                <?php fwrsw_admin_header(); ?>
    <h2><?php echo esc_html__('Slider Preview','full-width-responsive-slider-wp');?></h2>
    <br>
       <!-- fwrsw_print_responsive_full_width_slider_wp_func:<?php echo esc_html( fwrsw_marker_token() ); ?> --><div class='o-sliderContainer hasShadow pbSliderWrap<?php echo intval( $slider_id_print ); ?>' id="pbSliderWrap<?php echo esc_attr( $rand ); ?>" style="margin-top:0;">
        <div class='o-slider' id='pbSlider<?php echo esc_attr( $rand ); ?>'>
            <?php
                global $wpdb;
                $rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}e_fw_slider ORDER BY createdon DESC", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.

                  if(count($rows) > 0){
                      
                      foreach($rows as $row){

                                                        
                                        $imagename=$row['image_name'];
                                        $imageUploadTo=$pathToImagesFolder.'/'.$imagename;
                                        $imageUploadTo=str_replace("\\","/",$imageUploadTo);
                                        $pathinfo=pathinfo($imageUploadTo);
                                        $filenamewithoutextension=$pathinfo['filename'];
                                       
                                        
                                        $outputimg = $baseurl . $imagename;
                                        $title = (string) $row['title'];
                                        $image_description = (string) $row['image_description'];

                                           




                                    ?>         
                                     <div class="o-slider--item" data-image="<?php echo esc_url( $outputimg ); ?>">
                                        <?php if ( ! empty( $row['link_url'] ) ) : ?><a class="o-slider-link" href="<?php echo esc_url( $row['link_url'] ); ?>"<?php echo ! empty( $row['link_new_tab'] ) ? ' target="_blank" rel="noopener"' : ''; ?> style="position:absolute;top:0;left:0;right:0;bottom:0;z-index:1;" aria-label="<?php echo esc_attr( $title !== '' ? $title : __( 'Open slide link', 'full-width-responsive-slider-wp' ) ); ?>"></a><?php endif; ?>
                                        <div class="o-slider-textWrap">
                                          <?php if(trim($title)!=''):?>  
                                             <span class="o-slider-title"><?php echo esc_html( $title ); ?></span>
                                             <span class="a-divider"></span>
                                          <?php endif;?>   
                                           
                                          <?php if(trim($image_description)!=''):?>  
                                              <p class="o-slider-paragraph"><?php echo esc_html( $image_description ); ?> </p>
                                           <?php endif;?>   
                                        </div>
                                      </div>

                                    <?php } ?>  

                    <?php }?>   
        </div>
    </div>
     <?php if($settings['allow_btrans']):?>   
    <style>
        .o-slider .a-sliderBg{
            
            background: rgba(0, 0, 0, 0.5);
            transform: translateY(0);
            transition: all .8s;
            transition-delay: .4s;
        } 
        /* Divi Builder resets div backgrounds; restore only the colour (transform must stay with the rule above). */
        .et-db #et-boc .et-l .o-slider .a-sliderBg{ background: rgba(0, 0, 0, 0.5); }

    </style>  
    <?php endif;?>
    <script type="text/javascript">

        jQuery(document).ready(function() {


                 
               jQuery('#pbSlider<?php echo esc_js( $rand ); ?>').pbTouchSlider({
                    slider_Wrap: '#pbSliderWrap<?php echo esc_js( $rand ); ?>',
                    auto_slide:<?php echo (intval($settings['auto_slide']))==1?'true':'false' ?>,
                    auto_slide_interval:<?php echo intval($settings['auto_slide_interval']) ?>,
                    slider_Item_Width : 100,
                    slider_Threshold: 25,
                    slider_Speed:<?php echo intval($settings['slider_Speed']) ?>,
                    slider_Ease:'<?php echo esc_js( $settings['ease'] ); ?>',
                    slider_Stripes:<?php echo ! empty( $settings['allow_btrans'] ) ? 1 : 0; ?>,
                    slider_Drag : <?php echo (intval($settings['slider_Drag']))==1?'true':'false' ?>,
                    slider_Arrows: {
                      enabled : <?php echo (intval($settings['slider_Arrows']))==1?'true':'false' ?>
                    },
                    slider_Dots: {
                      class :'.o-slider-pagination',
                      enabled : <?php echo (intval($settings['slider_Dots']))==1?'true':'false' ?>,
                      preview : <?php echo (intval($settings['slider_Dots_prev']))==1?'true':'false' ?>
                    },
                    slider_Breakpoints: {
                        default: {
                            height: <?php echo intval($settings['height']) ?>
                        },
                        tablet: {
                            height: <?php echo intval($settings['height_tablets']) ?>,
                            media: 1024
                        },
                        smartphone: {
                            height: <?php echo intval($settings['height_sphone']) ?>,
                            media: 768
                        }
                    }
                  });  


        });


    </script>
    <h3><?php echo esc_html__('To print this slider into WordPress Post/Page use below code','full-width-responsive-slider-wp');?></h3>
    <input type="text" value='[fwrsw_print_responsive_full_width_slider_wp] ' style="width: 400px;height: 30px" onclick="this.focus();this.select()" />
    <div class="clear"></div>
    <h3><?php echo esc_html__('To print this slider into WordPress theme/template PHP files use below code','full-width-responsive-slider-wp');?></h3>
    <?php
        $shortcode='[fwrsw_print_responsive_full_width_slider_wp]';
    ?>
    <input type="text" value="&lt;?php echo do_shortcode('<?php echo esc_attr( $shortcode ); ?>'); ?&gt;" style="width: 400px;height: 30px" onclick="this.focus();this.select()" />
    <div class="clear"></div><!-- end fwrsw_print_responsive_full_width_slider_wp_func:<?php echo esc_html( fwrsw_marker_token() ); ?> --><?php

  }
    

    
function fwrsw_print_responsive_full_width_slider_wp_func($atts){

        fwrsw_mark_first_use();

        if ( fwrsw_engine() === 'modern' ) {
            return fwrsw_render_modern( is_array( $atts ) ? $atts : array() );
        }

        global $wpdb;
        $settings=get_option('fwrsw_full_width_settings');    
        $slider_id_print=1;
        $wpcurrentdir=dirname(__FILE__);
        $wpcurrentdir=str_replace("\\","/",$wpcurrentdir);
        $url = plugin_dir_url(__FILE__);
        
        $uploads = wp_upload_dir ();
        $baseDir = $uploads ['basedir'];
        $baseDir = str_replace ( "\\", "/", $baseDir );
        $pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp';

        $baseurl=$uploads['baseurl'];
        $baseurl.='/full-width-responsive-slider-wp/';
        $rand=uniqid('fwrsw_');
        
        wp_enqueue_style('full-width-slider-wp');
        wp_enqueue_style('full-width-responsive-slider-entypo');
        wp_enqueue_script ( 'jquery' );
        wp_enqueue_script ( 'full-width-responsive-slider-wp-hammer');
        wp_enqueue_script ( 'full-width-responsive-slider-wp-slider');
       
        ob_start();
    ?><!-- fwrsw_print_responsive_full_width_slider_wp_func:<?php echo esc_html( fwrsw_marker_token() ); ?> --><div class='o-sliderContainer hasShadow pbSliderWrap<?php echo intval( $slider_id_print ); ?>' id="pbSliderWrap<?php echo esc_attr( $rand ); ?>" style="margin-top:0;">
        <div class='o-slider' id='pbSlider<?php echo esc_attr( $rand ); ?>'>
            <?php
                global $wpdb;
                $rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}e_fw_slider ORDER BY createdon DESC", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- plugin's own table.

                  if(count($rows) > 0){
                      
                      foreach($rows as $row){

                                                        
                                        $imagename=$row['image_name'];
                                        $imageUploadTo=$pathToImagesFolder.'/'.$imagename;
                                        $imageUploadTo=str_replace("\\","/",$imageUploadTo);
                                        $pathinfo=pathinfo($imageUploadTo);
                                        $filenamewithoutextension=$pathinfo['filename'];
                                     
                                        $outputimg = $baseurl . $imagename;
                                        $title = (string) $row['title'];
                                        $image_description = (string) $row['image_description'];

                                           




                                    ?>         
                                     <div class="o-slider--item" data-image="<?php echo esc_url( $outputimg ); ?>">
                                        <?php if ( ! empty( $row['link_url'] ) ) : ?><a class="o-slider-link" href="<?php echo esc_url( $row['link_url'] ); ?>"<?php echo ! empty( $row['link_new_tab'] ) ? ' target="_blank" rel="noopener"' : ''; ?> style="position:absolute;top:0;left:0;right:0;bottom:0;z-index:1;" aria-label="<?php echo esc_attr( $title !== '' ? $title : __( 'Open slide link', 'full-width-responsive-slider-wp' ) ); ?>"></a><?php endif; ?>
                                        <div class="o-slider-textWrap">
                                          <?php if(trim($title)!=''):?>  
                                             <span class="o-slider-title"><?php echo esc_html( $title ); ?></span>
                                             <span class="a-divider"></span>
                                          <?php endif;?>   
                                          
                                          <?php if(trim($image_description)!=''):?>  
                                              <p class="o-slider-paragraph"><?php echo esc_html( $image_description ); ?> </p>
                                           <?php endif;?>   
                                        </div>
                                      </div>

                                    <?php } ?>  

                    <?php }?>   
        </div>
    </div>
     <?php if($settings['allow_btrans']):?>   
    <style>
        .o-slider .a-sliderBg{
            
            background: rgba(0, 0, 0, 0.5);
            transform: translateY(0);
            transition: all .8s;
            transition-delay: .4s;
        } 
        /* Divi Builder resets div backgrounds; restore only the colour (transform must stay with the rule above). */
        .et-db #et-boc .et-l .o-slider .a-sliderBg{ background: rgba(0, 0, 0, 0.5); }

    </style>  
    <?php endif;?>
    <script type="text/javascript">

     document.addEventListener("DOMContentLoaded", function() { 

              
                 
                 
               jQuery('#pbSlider<?php echo esc_js( $rand ); ?>').pbTouchSlider({
                    slider_Wrap: '#pbSliderWrap<?php echo esc_js( $rand ); ?>',
                    auto_slide:<?php echo (intval($settings['auto_slide']))==1?'true':'false' ?>,
                    auto_slide_interval:<?php echo intval($settings['auto_slide_interval']) ?>,
                    slider_Item_Width : 100,
                    slider_Threshold: 25,
                    slider_Speed:<?php echo intval($settings['slider_Speed']) ?>,
                    slider_Ease:'<?php echo esc_js( $settings['ease'] ); ?>',
                    slider_Stripes:<?php echo ! empty( $settings['allow_btrans'] ) ? 1 : 0; ?>,
                    slider_Drag : <?php echo (intval($settings['slider_Drag']))==1?'true':'false' ?>,
                    slider_Arrows: {
                      enabled : <?php echo (intval($settings['slider_Arrows']))==1?'true':'false' ?>
                    },
                    slider_Dots: {
                      class :'.o-slider-pagination',
                      enabled : <?php echo (intval($settings['slider_Dots']))==1?'true':'false' ?>,
                      preview : <?php echo (intval($settings['slider_Dots_prev']))==1?'true':'false' ?>
                    },
                    slider_Breakpoints: {
                        default: {
                            height: <?php echo intval($settings['height']) ?>
                        },
                        tablet: {
                            height: <?php echo intval($settings['height_tablets']) ?>,
                            media: 1024
                        },
                        smartphone: {
                            height: <?php echo intval($settings['height_sphone']) ?>,
                            media: 768
                        }
                    }
                  });  


        });


    </script><!-- end fwrsw_print_responsive_full_width_slider_wp_func:<?php echo esc_html( fwrsw_marker_token() ); ?> --><?php
        $output = ob_get_clean();
        return $output;
}
    

function fwrsw_e_gallery_get_wp_version() {
	global $wp_version;
	return $wp_version;
}

// also we will add an option function that will check for plugin admin page or not
function fwrsw_responsive_gallery__is_plugin_page() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only used to decide which admin assets to load.
	return in_array(
		$page,
		array(
			'responsive_full_width_slider_wp',
			'responsive_full_width_slider_wp_media_management',
			'responsive_full_width_slider_wp_media_preview',
		),
		true
	);
}

// add media WP scripts
function fwrsw_responsive_full_width_slider__admin_scripts_init() {
    
	if (fwrsw_responsive_gallery__is_plugin_page ()) {
		// double check for WordPress version and function exists
		if (function_exists ( 'wp_enqueue_media' ) && version_compare ( fwrsw_e_gallery_get_wp_version (), '3.5', '>=' )) {
			// call for new media manager
			wp_enqueue_media ();
		}
		wp_enqueue_style ( 'media' );
                 
                
	}
}

   /**
     * Per-request secret token used in the plugin's own output markers.
     *
     * Security: the old static markers could be typed by anyone (e.g. inside a
     * visitor comment) to make the cleanup filter rewrite core-escaped markup.
     * A random token that changes on every request cannot be guessed, so only
     * markup generated by this plugin's render function is touched.
     */
    function fwrsw_marker_token() {
        static $token = null;
        if ( null === $token ) {
            try {
                $token = bin2hex( random_bytes( 16 ) );
            } catch ( Exception $e ) {
                $token = wp_generate_password( 32, false, false );
            }
        }
        return $token;
    }

    function fwrsw_remove_extra_p_tags( $content ) {

        if ( ! is_string( $content ) || '' === $content ) {
            return $content;
        }

        $token = fwrsw_marker_token();
        $start = '<!-- fwrsw_print_responsive_full_width_slider_wp_func:' . $token . ' -->';
        $end   = '<!-- end fwrsw_print_responsive_full_width_slider_wp_func:' . $token . ' -->';

        // Only our own (token-signed) output is ever rewritten.
        if ( false === strpos( $content, $start ) ) {
            return $content;
        }

        $pattern = '/' . preg_quote( $start, '/' ) . '(.*)' . preg_quote( $end, '/' ) . '/Uis';
        $content = preg_replace_callback(
            $pattern,
            function ( $matches ) use ( $start, $end ) {
                $altered = str_replace( array( '<p>', '</p>' ), '', $matches[1] );
                // Safe: turning &#038; into & can never create a quote or tag delimiter.
                $altered = str_replace( '&#038;', '&', $altered );
                // NOTE: &#8221; is intentionally NOT decoded any more. Decoding entities
                // inside already-escaped markup lets attribute values break out (XSS).
                return $start . $altered . $end;
            },
            $content
        );

        $content = str_replace( '<p>' . $start, $start, $content );
        $content = str_replace( $end . '</p>', $end, $content );

        return $content;
    }
  
  
  function fwrsw_slider_mass_upload_wrsw(){
        
       global $wpdb; 
      
        $uploads = wp_upload_dir ();
        $baseDir = $uploads ['basedir'];
        $baseDir = str_replace ( "\\", "/", $baseDir );
        $pathToImagesFolder = $baseDir . '/full-width-responsive-slider-wp/';

      if ( ! check_ajax_referer( 'thumbnail-mass-image', 'thumbnail_security', false ) ) {
          wp_die( esc_html__( 'Security check fail', 'full-width-responsive-slider-wp' ) );
      }

      if ( ! empty( $_POST ) ) {
  
         if ( ! current_user_can( 'fwrsw_responsive_full_width_slider_add_image' ) ) {

           wp_die( esc_html__( 'Access Denied', 'full-width-responsive-slider-wp' ) );

         }
         $createdOn     = current_time( 'mysql' );
         $attachment_id = isset( $_POST['attachment_id'] ) ? absint( wp_unslash( $_POST['attachment_id'] ) ) : 0;
         $photoMeta = wp_get_attachment_metadata( $attachment_id );
        
         $open_link_in=0;
         $enable_light_box_img_desc=0;  
         $imageurl='';
         $imagename='';
         $title = isset( $_POST['imagetitle'] ) ? trim( htmlentities( sanitize_text_field( wp_unslash( $_POST['imagetitle'] ) ), ENT_QUOTES ) ) : '';
         $enable_light_box_img_desc=0;
         $image_description = isset( $_POST['image_description'] ) ? trim( htmlentities( sanitize_textarea_field( wp_unslash( $_POST['image_description'] ) ), ENT_QUOTES ) ) : '';
      
         if(is_array($photoMeta) and isset($photoMeta['file'])) {
             
                 $fileName=$photoMeta['file'];
                 $phyPath=ABSPATH;
                 $phyPath=str_replace("\\","/",$phyPath);
               
                 $pathArray=pathinfo($fileName);
               
                 $imagename=$pathArray['basename'];
                 $imagename_=$pathArray['filename'];
                 $file_ext=$pathArray['extension'];
                 $imagename=$imagename_.uniqid().".".$file_ext;
                 $upload_dir_n = wp_upload_dir(); 
                 $upload_dir_n=$upload_dir_n['basedir'];
                 $fileUrl=$upload_dir_n.'/'.$fileName;
                 $fileUrl=str_replace("\\","/",$fileUrl);
                 $wpcurrentdir=dirname(__FILE__);
                 $wpcurrentdir=str_replace("\\","/",$wpcurrentdir);
                 $imageUploadTo=$pathToImagesFolder."/".$imagename;
                 @copy($fileUrl, $imageUploadTo);
                 
                  if(!file_exists($imageUploadTo)){
                    fwrsw_save_image_remote($fileUrl,$imageUploadTo);
                   }
                           
          }
      
          
          if ( empty( $imagename ) ) {
              wp_die();
          }

          $source_url = wp_get_attachment_url( $attachment_id );

          $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- plugin's own table.
              $wpdb->prefix . 'e_fw_slider',
              array(
                  'title'              => $title,
                  'image_name'         => $imagename,
                  'image_description'  => $image_description,
                  'HdnMediaSelection'  => $source_url ? $source_url : '',
                  'createdon'          => $createdOn,
              ),
              array( '%s', '%s', '%s', '%s', '%s' )
          );
          wp_die(); 
         
      }  

 }

  add_filter('widget_text_content', 'fwrsw_remove_extra_p_tags', 999);
  add_filter('the_content', 'fwrsw_remove_extra_p_tags', 999);

  
function fwrsw_modify_render_block_defaults( $block_content, $block ) {

        // Never touch comment output (comment template, author name/link, content...).
        if ( is_array( $block ) && ! empty( $block['blockName'] )
            && ( 0 === strpos( $block['blockName'], 'core/comment' ) || 0 === strpos( $block['blockName'], 'core/post-comments' ) ) ) {
            return $block_content;
        }

        return fwrsw_remove_extra_p_tags( $block_content );
    }


add_filter( 'render_block', 'fwrsw_modify_render_block_defaults', 10, 2 );

