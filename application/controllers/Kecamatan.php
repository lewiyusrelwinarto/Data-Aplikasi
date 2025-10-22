<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kecamatan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('status') != 'login'){
            redirect('auth/login');
        }
        $this->load->model('M_data');
        $this->load->library('upload');
    }

	public function index()
	{
		$data['view'] = 'kecamatan/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['kecamatan'] = $this->M_data->selectDataWhere('*', 'kecamatan');

        $this->load->view('layouts/app', $data);
	}

    public function add()
	{
		$data['view'] = 'kecamatan/add';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $this->load->view('layouts/app', $data);
	}

    public function proses_add() 
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('kecamatan/add'));
        } else {
            $insert['nama'] = $this->input->post('nama');
            $this->db->insert('kecamatan', $insert);

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan kecamatan');
            redirect(base_url('kecamatan'));
        }
    }

    public function edit($id) 
    {
        $data['view'] = 'kecamatan/edit';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['kecamatan'] = $this->M_data->selectDataWhere('*', 'kecamatan', 'id', $id)->row();

        $this->load->view('layouts/app', $data);
    }

    public function proses_edit($id) 
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('kecamatan/edit/'.$id));
        } else {
            $insert['nama'] = $this->input->post('nama');
            $this->M_data->updateData($insert, 'kecamatan', 'id', $id);

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit kecamatan');
            redirect(base_url('kecamatan'));
        }
    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('kecamatan', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'kecamatan berhasil dihapus');
            redirect(base_url('kecamatan'));
        } else {
            $this->session->set_flashdata('gagal', 'kecamatan gagal dihapus');
            redirect(base_url('kecamatan'));
        }
    }
}
