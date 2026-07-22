<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DatabaseController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    public function change_database() {
        $new_db_name = $this->input->post('database_name');

        if (!empty($new_db_name)) {
            // Store new database name in session
            $this->session->set_userdata('selected_database', $new_db_name);
            echo json_encode(['status' => 'success', 'message' => "Database name changed. Refresh to apply."]);
        } else {
            echo json_encode(['status' => 'error', 'message' => "Database name cannot be empty"]);
        }
    }

    public function update_database_file() {
        // before: this method accepted a database name from POST and rewrote application/config/database.php.
        // $new_db_name = $this->input->post('database_name');
        //
        // if (!empty($new_db_name)) {
        //     $file_path = APPPATH . 'config/database.php';
        //     $config_content = file_get_contents($file_path);
        //
        //     // Replace database name dynamically
        //     $new_content = preg_replace(
        //         "/'database' => '(.*?)',/",
        //         "'database' => '".$new_db_name."',",
        //         $config_content
        //     );
        //
        //     if (file_put_contents($file_path, $new_content)) {
        //         echo json_encode(['status' => 'success', 'message' => "Database updated. Restart server to apply changes."]);
        //     } else {
        //         echo json_encode(['status' => 'error', 'message' => "Failed to update database.php file."]);
        //     }
        // } else {
        //     echo json_encode(['status' => 'error', 'message' => "Database name cannot be empty."]);
        // }

        // updated to: disable browser-based edits to database.php for safer GitHub and production deploys.
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(410)
            ->set_output(json_encode([
                'status' => 'error',
                'message' => 'Updating database.php from the browser is disabled.'
            ]));
    }
}
