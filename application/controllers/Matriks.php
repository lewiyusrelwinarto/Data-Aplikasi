<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matriks extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('status') != 'login'){
            redirect('auth/login');
        }
        $this->load->model('M_data');
        $this->load->library('upload');
    }

    public function hasil()
	{
		$data['view'] = 'matriks/hasil';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['cluster'] = $this->db->query(
                "SELECT 
                    * 
                FROM cluster 
                JOIN siswa ON cluster.siswa_id=siswa.id 
                JOIN kelas ON siswa.kelas_id=kelas.id 
                JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id 
                ORDER BY cluster ASC");

        $this->load->view('layouts/app', $data);
	}

    public function hasil2()
	{
		$data['view'] = 'matriks/hasil2';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['cluster'] = $this->db->query(
                "SELECT 
                    * , cluster_import.cluster
                FROM cluster_import 
                JOIN klasterisasi_import ON cluster_import.klasterisasi_import_id=klasterisasi_import.id 
                JOIN klasterisasi_data ON cluster_import.klasterisasi_data_id=klasterisasi_data.id 
                ORDER BY cluster_import.cluster ASC");

        $this->load->view('layouts/app', $data);
	}
}
