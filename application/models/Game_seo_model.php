<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Game_seo_model extends CI_Model
{
    public function get_page($game_id, $page_name, $site_id = null)
    {
        $this->db->where('game_id', $game_id);
        $this->db->where('page_name', $page_name);

        if ($site_id !== null) {
            $this->db->where('site_id', $site_id); // filter by selected site
        }

        $query = $this->db->get('game_seo_pages');
        return $query->row();
    }

    public function save_page($data)
    {
        $insert = [
            'site_id' => $data['site_id'],
            'game_id' => $data['game_id'],
            'page_name' => $data['page_name'],
            'meta_header' => $data['meta_header'],
            'page_title' => $data['page_title'],
            'sub_heading' => $data['sub_heading'],
            'page_html' => $data['page_html']
        ];

        $this->db->where('site_id', $data['site_id']);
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

    public function get_all_sites()
    {
        return $this->db->get('web_sites')->result();
    }

    public function get_all_games($site_id = null)
    {
        $query = $this->db->get('game_bazar');
        return $query->result();
    }
}
