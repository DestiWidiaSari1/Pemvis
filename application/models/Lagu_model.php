<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lagu_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_lagu() {
        return $this->db->get('lagu')->result();
    }

    public function get_detail($id) {
        return $this->db->get_where('lagu', ['id_lagu' => $id])->row();
    }

    public function search_lirik($keyword) {
        $this->db->like('judul_lagu', $keyword);
        $this->db->or_like('penyanyi', $keyword);
        return $this->db->get('lagu')->result();
    }

    public function get_populer() {
        $this->db->order_by('jumlah_dilihat', 'DESC');
        return $this->db->get('lagu', 5)->result();
    }

    public function insert_lagu($data) {
        return $this->db->insert('lagu', $data);
    }

    public function update_lagu($id, $data) {
        $this->db->where('id_lagu', $id);
        return $this->db->update('lagu', $data);
    }

    public function delete_lagu($id) {
        $this->db->where('id_lagu', $id);
        return $this->db->delete('lagu');
    }
}
?>