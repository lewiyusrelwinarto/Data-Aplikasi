<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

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
		$data['view'] = 'kelas/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['kelas'] = $this->M_data->selectDataWhere('*', 'kelas');

        $this->load->view('layouts/app', $data);
	}

    public function add()
	{
		$data['view'] = 'kelas/add';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $this->load->view('layouts/app', $data);
	}

    public function proses_add() 
    {
        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('kelas/add'));
        } else {
            $insert['nama_kelas'] = $this->input->post('nama_kelas');
            $this->db->insert('kelas', $insert);

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan kelas');
            redirect(base_url('kelas'));
        }
    }

    public function edit($id) 
    {
        $data['view'] = 'kelas/edit';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['kelas'] = $this->M_data->selectDataWhere('*', 'kelas', 'id', $id)->row();

        $this->load->view('layouts/app', $data);
    }

    public function proses_edit($id) 
    {
        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('kelas/edit/'.$id));
        } else {
            $insert['nama_kelas'] = $this->input->post('nama_kelas');
            $this->M_data->updateData($insert, 'kelas', 'id', $id);

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit kelas');
            redirect(base_url('kelas'));
        }
    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('kelas', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'kelas berhasil dihapus');
            redirect(base_url('kelas'));
        } else {
            $this->session->set_flashdata('gagal', 'kelas gagal dihapus');
            redirect(base_url('kelas'));
        }
    }
}
