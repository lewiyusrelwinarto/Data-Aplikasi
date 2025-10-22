<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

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
		$data['view'] = 'siswa/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['siswa'] = $this->db->query(
                "SELECT 
                    siswa.*, 
                    kelas.nama_kelas, 
                    kecamatan.nama 
                FROM siswa 
                JOIN kelas ON siswa.kelas_id=kelas.id
                JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id
                ORDER BY siswa.nama_lengkap ASC
            ");

        $this->load->view('layouts/app', $data);
	}

    public function add()
	{
		$data['view'] = 'siswa/add';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $data['kelas'] = $this->M_data->selectDataWhere('*', 'kelas')->result();
        $data['kecamatan'] = $this->M_data->selectDataWhere('*', 'kecamatan')->result();
        $data['jenis_kelamin'] = array('Laki-Laki', 'Perempuan');

        $this->load->view('layouts/app', $data);
	}

    public function proses_add() 
    {
        $this->form_validation->set_rules('kelas_id', 'Kelas', 'required');
        $this->form_validation->set_rules('kecamatan_id', 'Kecamatan', 'required');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('siswa/add'));
        } else {
            $insert['kecamatan_id'] = $this->input->post('kecamatan_id');
            $insert['kelas_id'] = $this->input->post('kelas_id');
            $insert['nama_lengkap'] = $this->input->post('nama_lengkap');
            $insert['jenis_kelamin'] = $this->input->post('jenis_kelamin');
            $insert['alamat'] = $this->input->post('alamat');
            $this->db->insert('siswa', $insert);

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan siswa');
            redirect(base_url('siswa'));
        }
    }

    public function edit($id) 
    {
        $data['view'] = 'siswa/edit';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $data['kelas'] = $this->M_data->selectDataWhere('*', 'kelas')->result();
        $data['kecamatan'] = $this->M_data->selectDataWhere('*', 'kecamatan')->result();
        $data['siswa'] = $this->M_data->selectDataWhere('*', 'siswa', 'id', $id)->row();

        $this->load->view('layouts/app', $data);
    }

    public function proses_edit($id) 
    {
        $this->form_validation->set_rules('kelas_id', 'Kelas', 'required');
        $this->form_validation->set_rules('kecamatan_id', 'Kecamatan', 'required');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('siswa/edit/'.$id));
        } else {
            $insert['kecamatan_id'] = $this->input->post('kecamatan_id');
            $insert['kelas_id'] = $this->input->post('kelas_id');
            $insert['nama_lengkap'] = $this->input->post('nama_lengkap');
            $insert['jenis_kelamin'] = $this->input->post('jenis_kelamin');
            $insert['alamat'] = $this->input->post('alamat');
            $this->M_data->updateData($insert, 'siswa', 'id', $id);

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit siswa');
            redirect(base_url('siswa'));
        }
    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('siswa', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'siswa berhasil dihapus');
            redirect(base_url('siswa'));
        } else {
            $this->session->set_flashdata('gagal', 'siswa gagal dihapus');
            redirect(base_url('siswa'));
        }
    }
}
