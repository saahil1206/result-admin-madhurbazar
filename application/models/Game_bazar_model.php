<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game_bazar_model extends CI_Model {

    // Fetch all games from the bazar table
    // public function get_all_games() {
    //     $query = $this->db->get('game_bazar'); // Replace 'game_bazar' with your actual table name
    //     return $query->result();
    // }

//     public function get_all_games($site_id = null) {
//     if ($site_id) {
//         $this->db->where('site_id', $site_id);
//     }
//     $query = $this->db->get('game_bazar'); 
//     return $query->result();
// }




public function get_all_games($site_id = null) {
    $this->db->select('g.*');
    $this->db->from('game_bazar g');
    // $this->db->join('game_seo_pages s', 's.game_id = g.id', 'left'); // join to get site_id

    // if ($site_id) {
    //     $this->db->where('s.site_id', $site_id); // filter by selected site
    // }

    $this->db->group_by('g.id'); // avoid duplicates if multiple pages exist
    $query = $this->db->get();
    return $query->result();
}


    // Fetch a specific SEO page for a game
    public function get_page($game_id, $page_name) {
        $this->db->where('game_id', $game_id);
        $this->db->where('page_name', $page_name);
        $query = $this->db->get('game_seo_pages');
        return $query->row();
    }

    // Save or update a page for a game
    public function save_page($data) {
        $insert = [
            'game_id' => $data['game_id'],
            'page_name' => $data['page_name'],
            'meta_header' => $data['meta_header'],
            'page_title' => $data['page_title'],
            'sub_heading' => $data['sub_heading'],
            'page_html' => $data['page_html']
        ];

        // check if record exists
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
}
