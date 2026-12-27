<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Kamar_model');
        $this->load->model('Tipe_kamar_model');
    }

    public function index()
    {
        $data['title'] = 'Beranda - Guest House';

        $data['tipe_kamar'] = $this->db
            ->select('
                tipe_kamar.*,
                (
                    SELECT COUNT(*)
                    FROM kamar
                    WHERE kamar.tipe_kamar_id = tipe_kamar.id
                    AND kamar.status = "Tersedia"
                ) AS jumlah_tersedia
            ', FALSE)
            ->order_by('tipe_kamar.id', 'ASC')
            ->get('tipe_kamar')
            ->result_array();

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/home', $data);
        $this->load->view('public/footer');
    }

    public function detail($id = NULL)
    {
        if ($id === NULL || !is_numeric($id)) {
            show_404();
            return;
        }

        $data['kamar'] = $this->Kamar_model->get_by_id($id);

        if (empty($data['kamar'])) {
            show_404();
            return;
        }

        $data['title'] = $data['kamar']['nama_kamar'] . ' - Puri Kelapa Guest House';

        $data['fotos'] = $this->Kamar_model->get_foto_by_kamar($id);

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/detail_kamar', $data);
        $this->load->view('public/footer');
    }


    public function detail_tipe($id = NULL)
    {
        if ($id === NULL || !is_numeric($id)) {
            show_404();
            return;
        }

        $data['kamar'] = $this->Tipe_kamar_model->get_by_id($id);

        if (empty($data['kamar'])) {
            show_404();
            return;
        }

        $data['title'] = $data['kamar']['nama_tipe'] . ' - Puri Kelapa Guest House';

        $data['fotos'] = $this->Tipe_kamar_model->get_foto($id);

        $data['jumlah_tersedia'] = $this->db
            ->where('tipe_kamar_id', $id)
            ->where('status', 'Tersedia')
            ->count_all_results('kamar');

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/detail_tipe', $data);
        $this->load->view('public/footer');
    }

}
