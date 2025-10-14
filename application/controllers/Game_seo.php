<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game_seo extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Game_bazar_model');
        $this->load->model('Game_seo_model');
    }

    // public function index() {
    //     $data['games'] = $this->Game_bazar_model->get_all_games();
    //     $this->load->view('admin/game_seo_view', $data);
    // }

//     public function index() {
//     $site_id = $this->input->get('site_id'); // get selected site from URL
//     $data['games'] = $this->Game_bazar_model->get_all_games($site_id); // fetch games filtered by site
//     $data['sites'] = $this->db->get('web_sites')->result(); // fetch all sites for dropdown
//     $data['selected_site'] = $site_id; // pass selected site to view
//     $this->load->view('admin/game_seo_view', $data);
// }
public function index() {
    $site_id = $this->input->get('site_id'); // site selected from dropdown
    $data['games'] = $this->Game_bazar_model->get_all_games($site_id);
    $data['sites'] = $this->db->get('web_sites')->result(); // to populate dropdown
    if (empty($site_id) && !empty($data['sites'])) {
        $site_id = $data['sites'][0]->id; // first site
    }
    $data['selected_site'] = $site_id;
    $this->load->view('admin/game_seo_view', $data);
}

    // public function edit_page($game_id, $page_name,$site_id = null) {
    //     $data['page'] = $this->Game_seo_model->get_page($game_id, $page_name);
    //     $data['game_id'] = $game_id;
    //     $data['page_name'] = $page_name;
    //     $data['site_id'] = $site_id;
    //     $this->load->view('admin/game_seo_edit', $data);
    // }


public function edit_page($game_id, $page_name, $site_id = null) {
    $data['page'] = $this->Game_seo_model->get_page($game_id, $page_name, $site_id); // pass site_id
    $data['game_id'] = $game_id;
    $data['page_name'] = $page_name;
    $data['site_id'] = $site_id;
    $this->load->view('admin/game_seo_edit', $data);
}








    public function save_page() {
        $this->Game_seo_model->save_page($this->input->post());
        redirect('game_seo');
    }





    public function game_seo_view()
{
    $this->load->model('Game_seo_model');

    // Get site list (for dropdown)
    $data['sites'] = $this->Game_seo_model->get_all_sites();

    // Get selected site (default = first site)
    $selected_site = $this->input->get('site_id');
    if (empty($selected_site) && !empty($data['sites'])) {
        $selected_site = $data['sites'][0]->id; // default first site
    }
    $data['selected_site'] = $selected_site;

    // Get games based on selected site
    // $data['games'] = $this->Game_seo_model->get_all_games($selected_site);
    $data['games'] = $this->Game_seo_model->get_all_games(); // no site filter


    // Load your Game SEO page
    $this->load->view('admin/game_seo_view', $data);
}

}
