<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tipe_kamar extends CI_Controller
{
    private $upload_path;

    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Tipe_kamar_model');
        $this->load->library('form_validation');
        $this->load->library('upload');

        $this->upload_path = FCPATH . 'assets/uploads/kamar/';

        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0777, TRUE);
        }
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Tipe Kamar';
        $data['tipe_kamar'] = $this->Tipe_kamar_model->get_all();
        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );
        $data['edit_tipe'] = NULL;
        $data['foto_galeri'] = array();

        if ($edit_id !== NULL) {
            $data['edit_tipe'] =
                $this->Tipe_kamar_model->get_by_id($edit_id);

            if (!$data['edit_tipe']) {
                show_404();
                return;
            }

            $data['foto_galeri'] =
                $this->Tipe_kamar_model->get_foto($edit_id);
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('tipe_kamar/index', $data);
        $this->load->view('templates/footer');
    }

    private function upload_image($field_name)
    {
        if (
            !isset($_FILES[$field_name]) ||
            empty($_FILES[$field_name]['name'])
        ) {
            return NULL;
        }

        $config['upload_path'] = $this->upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 5120;
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config, TRUE);

        if (!$this->upload->do_upload($field_name)) {
            return FALSE;
        }

        return $this->upload->data('file_name');
    }

    private function upload_gallery()
    {
        $uploaded_files = array();

        if (
            !isset($_FILES['foto_galeri']) ||
            empty($_FILES['foto_galeri']['name'][0])
        ) {
            return $uploaded_files;
        }

        $jumlah = count($_FILES['foto_galeri']['name']);

        for ($i = 0; $i < $jumlah; $i++) {
            if (empty($_FILES['foto_galeri']['name'][$i])) {
                continue;
            }

            $_FILES['foto_galeri_single'] = array(
                'name' => $_FILES['foto_galeri']['name'][$i],
                'type' => $_FILES['foto_galeri']['type'][$i],
                'tmp_name' => $_FILES['foto_galeri']['tmp_name'][$i],
                'error' => $_FILES['foto_galeri']['error'][$i],
                'size' => $_FILES['foto_galeri']['size'][$i]
            );

            $foto = $this->upload_image('foto_galeri_single');

            unset($_FILES['foto_galeri_single']);

            if ($foto === FALSE) {
                foreach ($uploaded_files as $file) {
                    if (file_exists($this->upload_path . $file)) {
                        unlink($this->upload_path . $file);
                    }
                }

                return FALSE;
            }

            if ($foto !== NULL) {
                $uploaded_files[] = $foto;
            }
        }

        return $uploaded_files;
    }

    public function store()
    {
        $this->form_validation->set_rules(
            'nama_tipe', 'Nama Tipe', 'required|trim'
        );

        $this->form_validation->set_rules(
            'harga', 'Harga', 'required|numeric'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );
            redirect('tipe_kamar');
            return;
        }

        $foto_utama = $this->upload_image('foto');

        if ($foto_utama === FALSE) {
            $this->session->set_flashdata(
                'error',
                $this->upload->display_errors('', '')
            );
            redirect('tipe_kamar');
            return;
        }

        $foto_galeri = $this->upload_gallery();

        if ($foto_galeri === FALSE) {
            if ($foto_utama && file_exists($this->upload_path . $foto_utama)) {
                unlink($this->upload_path . $foto_utama);
            }

            $this->session->set_flashdata(
                'error',
                $this->upload->display_errors('', '')
            );
            redirect('tipe_kamar');
            return;
        }

        $data = array(
            'nama_tipe' => $this->input->post('nama_tipe', TRUE),
            'harga' => $this->input->post('harga', TRUE),
            'fasilitas' => $this->input->post('fasilitas', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        );

        if ($foto_utama !== NULL) {
            $data['foto'] = $foto_utama;
        }

        $tipe_id = $this->Tipe_kamar_model->insert($data);

        if (!$tipe_id) {
            $this->session->set_flashdata(
                'error',
                'Tipe kamar gagal disimpan.'
            );
            redirect('tipe_kamar');
            return;
        }

        foreach ($foto_galeri as $index => $foto) {
            $this->Tipe_kamar_model->insert_foto(array(
                'tipe_kamar_id' => $tipe_id,
                'foto' => $foto,
                'urutan' => $index + 1
            ));
        }

        $this->session->set_flashdata(
            'success',
            'Tipe kamar berhasil ditambahkan.'
        );

        redirect('tipe_kamar');
    }

    public function update($id)
    {
        $tipe = $this->Tipe_kamar_model->get_by_id($id);

        if (!$tipe) {
            show_404();
            return;
        }

        $this->form_validation->set_rules(
            'nama_tipe', 'Nama Tipe', 'required|trim'
        );

        $this->form_validation->set_rules(
            'harga', 'Harga', 'required|numeric'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );
            redirect('tipe_kamar/index/' . $id);
            return;
        }

        $foto_utama = $this->upload_image('foto');

        if ($foto_utama === FALSE) {
            $this->session->set_flashdata(
                'error',
                $this->upload->display_errors('', '')
            );
            redirect('tipe_kamar/index/' . $id);
            return;
        }

        $foto_galeri = $this->upload_gallery();

        if ($foto_galeri === FALSE) {
            if ($foto_utama && file_exists($this->upload_path . $foto_utama)) {
                unlink($this->upload_path . $foto_utama);
            }

            $this->session->set_flashdata(
                'error',
                $this->upload->display_errors('', '')
            );
            redirect('tipe_kamar/index/' . $id);
            return;
        }

        $data = array(
            'nama_tipe' => $this->input->post('nama_tipe', TRUE),
            'harga' => $this->input->post('harga', TRUE),
            'fasilitas' => $this->input->post('fasilitas', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        );

        if ($foto_utama !== NULL) {
            $data['foto'] = $foto_utama;
        }

        $this->Tipe_kamar_model->update($id, $data);

        foreach ($foto_galeri as $index => $foto) {
            $this->Tipe_kamar_model->insert_foto(array(
                'tipe_kamar_id' => $id,
                'foto' => $foto,
                'urutan' => $index + 1
            ));
        }

        $this->session->set_flashdata(
            'success',
            'Tipe kamar berhasil diperbarui.'
        );

        redirect('tipe_kamar');
    }

    public function delete($id)
    {
        $tipe = $this->Tipe_kamar_model->get_by_id($id);

        if (!$tipe) {
            show_404();
            return;
        }

        $this->Tipe_kamar_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Tipe kamar berhasil dihapus.'
        );

        redirect('tipe_kamar');
    }
}
