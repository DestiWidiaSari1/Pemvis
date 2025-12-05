<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lagu_model extends CI_Model {

    // Konstruktor untuk load database
    public function __construct() {
        parent::__construct();
        //Meload koneksi database supaya bisa akses digunakan di fungsi lain
        $this->load->database();
    }

    //Mengambil semua data lagu dari tabel lagu
    public function get_all_lagu() {
        //Select * from lagu
        //Mengambil semua data lagu dari tabel lagu
        return $this->db->get('lagu')->result();
    }

    //Mengambil detail lagu berdasarkan ID
    public function get_detail($id) {
        //Select * from lagu where id_lagu = $id
        //Mengambil satu baris data lagu sesuai ID
        return $this->db->get_where('lagu', ['id_lagu' => $id])->row();
    }

    //Mencari lirik berdasarkan keyword (judul atau penyanyi)
    public function search_lirik($keyword) {
        //Select * from lagu where judul_lagu like '%$keyword%' or penyanyi like '%$keyword%'
        //Mencari lagu yang judul atau penyanyinya mengandung keyword
        $this->db->like('judul_lagu', $keyword);
        $this->db->or_like('penyanyi', $keyword);
        return $this->db->get('lagu')->result();
    }

    //Mengambil 5 lagu terpopuler berdasarkan jumlah_dilihat
    public function get_populer() {
        //Select * from lagu order by jumlah_dilihat desc limit 5
        //Mengambil 5 lagu dengan jumlah_dilihat dari terbesar ke kecil
        $this->db->order_by('jumlah_dilihat', 'DESC');
        return $this->db->get('lagu', 5)->result();
    }
}
?>
