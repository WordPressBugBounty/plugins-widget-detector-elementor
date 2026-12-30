<?php
defined('WINTER_MVC_PATH') OR exit('No direct script access allowed');

class Wde_settings extends Winter_MVC_Controller {

	public function __construct(){
		parent::__construct();
	}
    
    // Edit listing method
	public function index()
	{
        $this->load->model('settings_m');

        $this->data['db_data'] = NULL;
        $this->data['form'] = &$this->form;
        $this->data['fields'] = $this->settings_m->fields_list;

        if($this->form->run($this->data['fields']))
        {
            if ( ! current_user_can( 'manage_options' ) ) {
                wp_die( '', 403 );
            }
            check_admin_referer( 'wde_settings_save' );

            // Save procedure for basic data
    
            $data = $this->settings_m->prepare_data($this->input->post(), $this->data['fields']);

            // Save standard wp post

            foreach($data as $key => $val)
            {
                update_option( $key, $val, TRUE);
            }         

            // redirect
            if(empty($listing_post_id) && !empty($id))
            {
                //wp_redirect(admin_url("admin.php?page=wde_settings&is_updated=true"));
                exit;
            }
                
        }

        // Fetch only known settings keys (never load the entire wp_options table).
        $this->data['db_data'] = array();
        foreach ( $this->data['fields'] as $field_def ) {
            $field_key = is_array( $field_def ) ? $field_def['field'] : $field_def->field;
            $this->data['db_data'][ $field_key ] = get_option( $field_key );
        }

        $this->load->view('wde_settings/index', $this->data);
    }
    
}
