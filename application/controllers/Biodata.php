<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Biodata extends CI_Controller {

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
		$data['view'] = 'biodata/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['biodata'] = $this->M_data->selectDataWhere('*', 'biodata');

        $this->load->view('layouts/app', $data);
	}

    public function add()
	{
		$data['view'] = 'biodata/add';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $this->load->view('layouts/app', $data);
	}

    public function proses_add() 
    {
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('biodata/add'));
        } else {
            $insert['deskripsi'] = $this->input->post('deskripsi');

            $config['upload_path'] = "assets/images/";
            $config['overwrite'] = TRUE;            
            $config['allowed_types'] = 'svg|SVG|jpg|bmp|BMP|png|PNG|JPG|jpeg|JPEG|gif|GIF|webp|WEBP';
            $dname = explode(".", $_FILES['gambar']['name']);
            $ext = end($dname);
            $nama = 'Gambar'."-".time().'-'.rand(100,999).".".$ext;
            $config['file_name'] = $nama;
            $config['remove_spaces'] = FALSE;
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('gambar')) {
            } else {
                $upload_data = $this->upload->data();

                $insert['gambar'] = 'assets/images/'.$nama;
            }

            $this->db->insert('biodata', $insert);

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan biodata');
            redirect(base_url('biodata'));
        }
    }

    public function edit($id) 
    {
        $data['view'] = 'biodata/edit';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['biodata'] = $this->M_data->selectDataWhere('*', 'biodata', 'id', $id)->row();

        $this->load->view('layouts/app', $data);
    }

    public function proses_edit($id) 
    {
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('biodata/edit/'.$id));
        } else {
            $insert['deskripsi'] = $this->input->post('deskripsi');

            $config['upload_path'] = "assets/images/";
            $config['overwrite'] = TRUE;            
            $config['allowed_types'] = 'svg|SVG|jpg|bmp|BMP|png|PNG|JPG|jpeg|JPEG|gif|GIF|webp';
            $dname = explode(".", $_FILES['gambar']['name']);
            $ext = end($dname);
            $nama = 'Gambar'."-".time().'-'.rand(100,999).".".$ext;
            $config['file_name'] = $nama;
            $config['remove_spaces'] = FALSE;
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('gambar')) {
            } else {
                $upload_data = $this->upload->data();

                $insert['gambar'] = 'assets/images/'.$nama;
            }

            $this->M_data->updateData($insert, 'biodata', 'id', $id);

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit biodata');
            redirect(base_url('biodata'));
        }
    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('biodata', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'biodata berhasil dihapus');
            redirect(base_url('biodata'));
        } else {
            $this->session->set_flashdata('gagal', 'biodata gagal dihapus');
            redirect(base_url('biodata'));
        }
    }
}
