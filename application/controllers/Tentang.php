<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tentang extends CI_Controller {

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
		$data['view'] = 'tentang/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['tentang'] = $this->M_data->selectDataWhere('*', 'tentang');

        $this->load->view('layouts/app', $data);
	}

    public function add()
	{
		$data['view'] = 'tentang/add';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $this->load->view('layouts/app', $data);
	}

    public function proses_add() 
    {
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('tentang/add'));
        } else {
            $insert['judul'] = $this->input->post('judul');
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

            $this->db->insert('tentang', $insert);

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan tentang');
            redirect(base_url('tentang'));
        }
    }

    public function edit($id) 
    {
        $data['view'] = 'tentang/edit';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['tentang'] = $this->M_data->selectDataWhere('*', 'tentang', 'id', $id)->row();

        $this->load->view('layouts/app', $data);
    }

    public function proses_edit($id) 
    {
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('tentang/edit/'.$id));
        } else {
            $insert['judul'] = $this->input->post('judul');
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

            $this->M_data->updateData($insert, 'tentang', 'id', $id);

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit tentang');
            redirect(base_url('tentang'));
        }
    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('tentang', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'tentang berhasil dihapus');
            redirect(base_url('tentang'));
        } else {
            $this->session->set_flashdata('gagal', 'tentang gagal dihapus');
            redirect(base_url('tentang'));
        }
    }
}
