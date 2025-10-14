<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game_seo_model extends CI_Model {

    // Get a specific page for a game
    // public function get_page($game_id, $page_name) {
    //     $this->db->where('game_id', $game_id);
    //     $this->db->where('page_name', $page_name);
    //     $query = $this->db->get('game_seo_pages');
    //     return $query->row();
    // }
public function get_page($game_id, $page_name, $site_id = null) {
    $this->db->where('game_id', $game_id);
    $this->db->where('page_name', $page_name);
    
    if($site_id !== null) {
        $this->db->where('site_id', $site_id); // filter by selected site
    }

    $query = $this->db->get('game_seo_pages');
    return $query->row();
}
    // Save or update a page
    public function save_page($data) {
        $insert = [
            'site_id' => $data['site_id'],
            'game_id' => $data['game_id'],
            'page_name' => $data['page_name'],
            'meta_header' => $data['meta_header'],
            'page_title' => $data['page_title'],
            'sub_heading' => $data['sub_heading'],
            'page_html' => $data['page_html']
        ];

        // Check if record exists
        $this->db->where('game_id', $data['game_id']);
        $this->db->where('page_name', $data['page_name']);
        $exists = $this->db->get('game_seo_pages')->row();

        if ($exists) {
            $this->db->where('id', $exists->id);
            $this->db->update('game_seo_pages', $insert);
        } else {
            $this->db->insert('game_seo_pages', $insert);
        }
    }

    // Get all sites for dropdown
    public function get_all_sites() {
        return $this->db->get('web_sites')->result();
    }

    // Get all games optionally filtered by site
    // public function get_all_games($site_id = null) {
    //     $this->db->select('*');
    //     $this->db->from('game_bazar');
    //     if ($site_id) {
    //         $this->db->where('site_id', $site_id);
    //     }
    //     $query = $this->db->get();
    //     return $query->result();
    // }


    public function get_all_games($site_id = null) {
    $query = $this->db->get('game_bazar');
    return $query->result();
}

}


