<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lagu extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Lagu_model');
    }
    public function index() {
        $data['lagu'] = $this->Lagu_model->get_all_lagu();
        $this->load->view('partials/header');
        $this->load->view('homepage', $data);
        $this->load->view('partials/footer');
    }
    public function tambah() {
        $this->load->view('partials/header');
        $this->load->view('form_lagu', ['action' => 'tambah']);
        $this->load->view('partials/footer');
    }
    public function simpan() {
        $config['upload_path']   = './assets/album/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; 
        $config['file_name']     = time().'_'.$_FILES['foto_album']['name'];

        $this->load->library('upload', $config);

        $foto_album = 'default.jpg'; 
        if ($this->upload->do_upload('foto_album')) {
            $upload_data = $this->upload->data();
            $foto_album  = $upload_data['file_name'];
        }

        $data = [
            'judul_lagu'     => $this->input->post('judul_lagu'),
            'penyanyi'       => $this->input->post('penyanyi'),
            'album'          => $this->input->post('album'),
            'tahun_rilis'    => $this->input->post('tahun_rilis'),
            'lirik'          => $this->input->post('lirik'),
            'foto_album'     => $foto_album,
            'populer'        => 0,
            'jumlah_dilihat' => 0
        ];

        $this->Lagu_model->insert_lagu($data);
        $this->session->set_flashdata('pesan', 'Lagu berhasil ditambahkan!');
        redirect('lagu');
    }
    public function edit($id_lagu) {
        $data['lagu']   = $this->Lagu_model->get_detail($id_lagu);
        $data['action'] = 'edit';
        
        $this->load->view('partials/header');
        $this->load->view('form_lagu', $data);
        $this->load->view('partials/footer');
    }
    public function update($id_lagu) {
        $data = [
            'judul_lagu'  => $this->input->post('judul_lagu'),
            'penyanyi'    => $this->input->post('penyanyi'),
            'album'       => $this->input->post('album'),
            'tahun_rilis' => $this->input->post('tahun_rilis'),
            'lirik'       => $this->input->post('lirik'),
        ];

        if (!empty($_FILES['foto_album']['name'])) {
            $config['upload_path']   = './assets/album/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = 2048;
            $config['file_name']     = time().'_'.$_FILES['foto_album']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_album')) {
                $upload_data = $this->upload->data();
                $data['foto_album'] = $upload_data['file_name'];
            }
        }

        $this->Lagu_model->update_lagu($id_lagu, $data);
        $this->session->set_flashdata('pesan', 'Lagu berhasil diperbarui!');
        redirect('lagu');
    }
    public function hapus($id_lagu) {
        $this->Lagu_model->delete_lagu($id_lagu);
        $this->session->set_flashdata('pesan', 'Lagu berhasil dihapus!');
        redirect('lagu');
    }
    public function cari_lirik() {
        $keyword = $this->input->get('keyword', TRUE);
        $data['keyword'] = $keyword;
        $data['hasil'] = $this->Lagu_model->search_lirik($keyword);
        $this->load->view('partials/header');
        $this->load->view('cari_lirik_view', $data);
        $this->load->view('partials/footer');
    }
    public function kontak() {
        $this->load->view('partials/header');
        $this->load->view('kontak_view');
        $this->load->view('partials/footer');
    }
    public function lirik_populer() {
        $data['populer'] = $this->Lagu_model->get_populer();
        $this->load->view('partials/header');
        $this->load->view('lirik_populer_view', $data);
        $this->load->view('partials/footer');
    }

    public function detail($id_lagu) {
        $lagu = $this->Lagu_model->get_detail($id_lagu);
        $this->Lagu_model->update_lagu($id_lagu, ['jumlah_dilihat' => $lagu->jumlah_dilihat + 1]);

        $data['lagu'] = $lagu;
        $this->load->view('partials/header');
        $this->load->view('lagu_detail_view', $data);
        $this->load->view('partials/footer');
    }
}
?>