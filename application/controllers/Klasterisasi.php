<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Jakarta');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Klasterisasi extends CI_Controller {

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
		$data['view'] = 'klasterisasi/index';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $data['siswa'] = $this->db->query(
            "SELECT 
                siswa.*, 
                kelas.nama_kelas, 
                kecamatan.nama,
                kecamatan.nilai 
            FROM siswa 
            JOIN kelas ON siswa.kelas_id=kelas.id
            JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id
            ORDER BY siswa.nama_lengkap ASC
        ")->result();
        $data['klasterisasi'] = $this->db->query(
                "SELECT 
                    a.*, 
                    b.nama_lengkap as c1_siswa,
                    c.nama_lengkap as c2_siswa,
                    d.nama_lengkap as c3_siswa
                FROM klasterisasi a 
                JOIN siswa b ON a.c1=b.id
                JOIN siswa c ON a.c2=c.id
                JOIN siswa d ON a.c3=d.id
            ");

        $query = $this->db->query("SELECT max(kelompok) as kelompok_max FROM klasterisasi");
        if ($query->num_rows() > 0) {
            $urutan = $query->row()->kelompok_max;
            $urutan++;
            $data['kelompok_max'] = $urutan;
        } else {
            $data['kelompok_max'] = 1;
        }

        $this->load->view('layouts/app', $data);
	}

    public function store()
    {
        $this->form_validation->set_rules('c1', 'C1', 'required');
        $this->form_validation->set_rules('c2', 'C2', 'required');
        $this->form_validation->set_rules('c3', 'c3', 'required');
        if ($this->form_validation->run()==FALSE) {
            $this->session->set_flashdata('gagal', validation_errors());
            redirect(base_url('klasterisasi'));
        } else {
            $insert['kelompok'] = $this->input->post('kelompok');
            $insert['c1'] = $this->input->post('c1');
            $insert['c2'] = $this->input->post('c2');
            $insert['c3'] = $this->input->post('c3');
            $this->db->insert('klasterisasi', $insert);
            $barang_id = $this->db->insert_id();

            $this->session->set_flashdata('berhasil', 'Berhasil mengedit klasterisasi');
            redirect(base_url('klasterisasi'));
        }
    }

    public function hitung($id)
    {
        $data['view'] = 'klasterisasi/hitung';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $data['siswa'] = $this->db->query(
            "SELECT 
                siswa.*, 
                kelas.nama_kelas, 
                kecamatan.nama,
                kecamatan.nilai 
            FROM siswa 
            JOIN kelas ON siswa.kelas_id=kelas.id
            JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id
            ORDER BY siswa.nama_lengkap ASC
        ")->result();
        $data['klasterisasi'] = $klasterisasi = $this->db->query(
                "SELECT 
                    a.*, 
                    b.nama_lengkap as c1_siswa,
                    e.nilai as c1_nilai,
                    c.nama_lengkap as c2_siswa,
                    f.nilai as c2_nilai,
                    d.nama_lengkap as c3_siswa,
                    g.nilai as c3_nilai
                FROM klasterisasi a 
                JOIN siswa b ON a.c1=b.id
                JOIN kecamatan e ON b.kecamatan_id=e.id
                JOIN siswa c ON a.c2=c.id
                JOIN kecamatan f ON c.kecamatan_id=f.id
                JOIN siswa d ON a.c3=d.id
                JOIN kecamatan g ON d.kecamatan_id=g.id
                WHERE a.id = '$id'
            ")->row();
        
        $tahap = $this->db->query("SELECT * FROM tahap WHERE klasterisasi_id = '$id'");
        if ($tahap->num_rows() < 1) {
            $data['tahap'] = 1;
            $data['c1_nilai'] = $klasterisasi->c1_nilai;
            $data['c2_nilai'] = $klasterisasi->c2_nilai;
            $data['c3_nilai'] = $klasterisasi->c3_nilai;
        } else {
            $tahap = $this->db->query("SELECT *, MAX(tahap) FROM tahap WHERE klasterisasi_id = '$id' GROUP BY tahap.id")->row();
            $data['tahap'] = $tahap->tahap;
            $data['c1_nilai'] = $tahap->nilai_1_c1;
            $data['c2_nilai'] = $tahap->nilai_1_c2;
            $data['c3_nilai'] = $tahap->nilai_1_c3;
        }

        $data['datacluster'] = $this->db->query(
            "SELECT 
                * 
            FROM cluster 
            JOIN siswa ON cluster.siswa_id=siswa.id 
            JOIN kelas ON siswa.kelas_id=kelas.id 
            JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id 
            ORDER BY cluster ASC");

        $this->load->view('layouts/app', $data);
    }

    public function proses_hitung($id)
    {
        $klasterisasi = $this->db->query(
            "SELECT 
                a.*, 
                b.nama_lengkap as c1_siswa,
                e.nilai as c1_nilai,
                c.nama_lengkap as c2_siswa,
                f.nilai as c2_nilai,
                d.nama_lengkap as c3_siswa,
                g.nilai as c3_nilai
            FROM klasterisasi a 
            JOIN siswa b ON a.c1=b.id
            JOIN kecamatan e ON b.kecamatan_id=e.id
            JOIN siswa c ON a.c2=c.id
            JOIN kecamatan f ON c.kecamatan_id=f.id
            JOIN siswa d ON a.c3=d.id
            JOIN kecamatan g ON d.kecamatan_id=g.id
            WHERE a.id = '$id'
        ")->row();

        $button = $this->input->post('button');

        if ($button == 0) {
            $tahap = $this->db->query("SELECT * FROM tahap WHERE klasterisasi_id = '$id'");
            if ($tahap->num_rows() < 1) {
                $insert['tahap'] = 1;
                $insert['klasterisasi_id'] = $id;
                $insert['nilai_1_c1'] = $klasterisasi->c1_nilai;
                $insert['nilai_1_c2'] = $klasterisasi->c2_nilai;
                $insert['nilai_1_c3'] = $klasterisasi->c3_nilai;
                $this->M_data->insert($insert, 'tahap');
    
                $insert2['tahap'] = 2;
                $insert2['klasterisasi_id'] = $id;
                $insert2['nilai_1_c1'] = $this->input->post('nilai_1_c1');
                $insert2['nilai_1_c2'] = $this->input->post('nilai_1_c2');
                $insert2['nilai_1_c3'] = $this->input->post('nilai_1_c3');
                $this->M_data->insert($insert2, 'tahap');
            } else {
                $query = $this->M_data->selectDataWhere('max(tahap) as max_tahap', 'tahap');
                $urutan = $query->row()->max_tahap;
                $urutan++;
                
                $insert2['tahap'] = $urutan;
                $insert2['klasterisasi_id'] = $id;
                $insert2['nilai_1_c1'] = $this->input->post('nilai_1_c1');
                $insert2['nilai_1_c2'] = $this->input->post('nilai_1_c2');
                $insert2['nilai_1_c3'] = $this->input->post('nilai_1_c3');
                $this->M_data->insert($insert2, 'tahap');
            }

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan perhitungan');
            redirect(base_url('klasterisasi/hitung/'.$id));
        } else {
            $update['status'] = 'selesai';
            $this->M_data->updateData($update, 'klasterisasi', 'id', $id);

            for ($i=0; $i < count($this->input->post('siswa_id')); $i++) { 
                $insert['klasterisasi_id'] = $id;
                $insert['siswa_id'] = $this->input->post('siswa_id')[$i];
                $insert['nilai_1'] = $this->input->post('nilai_1')[$i];
                $insert['cluster'] = $this->input->post('cluster')[$i];
                $this->M_data->insert($insert, 'hasil_klasterisasi');

                $rangking['siswa_id'] = $this->input->post('siswa_id')[$i];
                $rangking['cluster'] = $this->input->post('cluster')[$i];
                $this->M_data->insert($rangking, 'cluster');
            }

            $this->session->set_flashdata('berhasil', 'Perhitungan Selesai');
            redirect(base_url('klasterisasi/hitung/'.$id));
        }

    }

    public function data_import()
	{
		$data['view'] = 'klasterisasi/index2';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();
        $data['klasterisasi'] = $this->db->query(
                "SELECT 
                    a.*
                FROM klasterisasi_import a 
            ");

        $query = $this->db->query("SELECT max(kelompok) as kelompok_max FROM klasterisasi_import");
        if ($query->num_rows() > 0) {
            $urutan = $query->row()->kelompok_max;
            $urutan++;
            $data['kelompok_max'] = $urutan;
        } else {
            $data['kelompok_max'] = 1;
        }

        $this->load->view('layouts/app', $data);
	}

    public function import() {
        
        $config['upload_path'] = "assets/documents/";
        $config['overwrite'] = TRUE;            
        $config['allowed_types'] = 'csv|CSV|xlsx|XLSX|xls|XLS';
        $dname = explode(".", $_FILES['file']['name']);
        $ext = end($dname);
        $nama = 'Data'."-".time().'-'.rand(100,999).".".$ext;
        $config['file_name'] = $nama;
        $config['remove_spaces'] = FALSE;
        $this->upload->initialize($config);
        $json 		= [];
        if (!$this->upload->do_upload('file')) {
            $this->session->set_flashdata('gagal', 'Gagal');
            redirect(base_url('klasterisasi/data_import'));
		} else {
            $file_data 	= $this->upload->data();
            
            if('csv' == $ext) {
                $reader 	= new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            } else {
                $reader 	= new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }
            $spreadsheet 	= $reader->load('assets/documents/'.$nama);
            $sheet_data 	= $spreadsheet->getActiveSheet()->toArray();
            $list 			= [];
            $c1 			= [];
            $c2 			= [];
            $c3 			= [];
            foreach($sheet_data as $key => $val) {
                if($key != 0) {
                    $c1[$key] = $val[1];
                    $c2[$key] = $val[1];
                    $c3[$key] = $val[1];
                }
            }
    
            $insert['kelompok'] = $this->input->post('kelompok');
            $insert['c1'] = $c1[1];
            $insert['c2'] = $c2[2];
            $insert['c3'] = $c3[3];
            $this->db->insert('klasterisasi_import', $insert);
            $kelompok = $this->db->insert_id();

            foreach($sheet_data as $key => $val) {
                if($key != 0) {
                    $list [] = [
                        'klasterisasi_import_id' => $kelompok,
                        'nama'					=> $val[0],
                        'nilai_1'			    => $val[1],
                    ];
                }
            }
    
            $this->db->insert_batch('klasterisasi_data', $list);
    
            $this->session->set_flashdata('berhasil', 'Berhasil mengimport klasterisasi');
            redirect(base_url('klasterisasi/data_import'));
		}
	}

    public function hitung2($id)
    {
        $data['view'] = 'klasterisasi/hitung2';
        $data['settings'] = $this->M_data->selectDataWhere('*', 'setting')->row();

        $data['klasterisasi_data'] = $this->db->query(
            "SELECT 
                a.*
            FROM klasterisasi_data a 
            WHERE a.klasterisasi_import_id = '$id'
        ")->result();

        $data['klasterisasi'] = $klasterisasi = $this->db->query(
                "SELECT 
                    a.*
                FROM klasterisasi_import a 
                WHERE a.id = '$id'
            ")->row();
        
        $tahap = $this->db->query("SELECT * FROM tahap_import WHERE klasterisasi_import_id = '$id'");
        if ($tahap->num_rows() < 1) {
            $data['tahap'] = 1;
            $data['c1_nilai'] = $klasterisasi->c1;
            $data['c2_nilai'] = $klasterisasi->c2;
            $data['c3_nilai'] = $klasterisasi->c3;
        } else {
            $tahap = $this->db->query("SELECT *, MAX(tahap) FROM tahap_import WHERE klasterisasi_import_id = '$id' GROUP BY tahap_import.id ORDER BY id DESC")->row();
            $data['tahap'] = $tahap->tahap;
            $data['c1_nilai'] = $tahap->nilai_1_c1;
            $data['c2_nilai'] = $tahap->nilai_1_c2;
            $data['c3_nilai'] = $tahap->nilai_1_c3;
        }

        $data['datacluster'] = $this->db->query(
            "SELECT 
                * 
            FROM cluster 
            JOIN siswa ON cluster.siswa_id=siswa.id 
            JOIN kelas ON siswa.kelas_id=kelas.id 
            JOIN kecamatan ON siswa.kecamatan_id=kecamatan.id 
            ORDER BY cluster ASC");

        $this->load->view('layouts/app', $data);
    }

    public function proses_hitung2($id)
    {
        $klasterisasi = $this->db->query(
            "SELECT 
                a.*
            FROM klasterisasi_import a 
            WHERE a.id = '$id'
        ")->row();

        $button = $this->input->post('button');

        if ($button == 0) {
            $tahap = $this->db->query("SELECT * FROM tahap_import WHERE klasterisasi_import_id = '$id'");
            if ($tahap->num_rows() < 1) {
                $insert['tahap'] = 1;
                $insert['klasterisasi_import_id'] = $id;
                $insert['nilai_1_c1'] = $klasterisasi->c1;
                $insert['nilai_1_c2'] = $klasterisasi->c2;
                $insert['nilai_1_c3'] = $klasterisasi->c3;
                $this->M_data->insert($insert, 'tahap_import');
    
                $insert2['tahap'] = 2;
                $insert2['klasterisasi_import_id'] = $id;
                $insert2['nilai_1_c1'] = $this->input->post('nilai_1_c1');
                $insert2['nilai_1_c2'] = $this->input->post('nilai_1_c2');
                $insert2['nilai_1_c3'] = $this->input->post('nilai_1_c3');
                $this->M_data->insert($insert2, 'tahap_import');
            } else {
                // $query = $this->M_data->selectDataWhere('max(tahap) as max_tahap', 'tahap_import');
                $query = $this->db->query("SELECT MAX(tahap) as max_tahap FROM tahap_import WHERE klasterisasi_import_id = '$id'");
                $urutan = $query->row()->max_tahap;
                $urutan++;
                
                $insert2['tahap'] = $urutan;
                $insert2['klasterisasi_import_id'] = $id;
                $insert2['nilai_1_c1'] = $this->input->post('nilai_1_c1');
                $insert2['nilai_1_c2'] = $this->input->post('nilai_1_c2');
                $insert2['nilai_1_c3'] = $this->input->post('nilai_1_c3');
                $this->M_data->insert($insert2, 'tahap_import');
            }

            $this->session->set_flashdata('berhasil', 'Berhasil menambahkan perhitungan');
            redirect(base_url('klasterisasi/hitung2/'.$id));
        } else {
            $update['status'] = 'selesai';
            $this->M_data->updateData($update, 'klasterisasi_import', 'id', $id);

            for ($i=0; $i < count($this->input->post('klasterisasi_data_id')); $i++) { 
                $insert['klasterisasi_import_id'] = $id;
                $insert['klasterisasi_data_id'] = $this->input->post('klasterisasi_data_id')[$i];
                $insert['nilai_1'] = $this->input->post('nilai_1')[$i];
                $insert['cluster'] = $this->input->post('cluster')[$i];
                $this->M_data->insert($insert, 'hasil_klasterisasi_import');

                $rangking['klasterisasi_import_id'] = $id;
                $rangking['klasterisasi_data_id'] = $this->input->post('klasterisasi_data_id')[$i];
                $rangking['cluster'] = $this->input->post('cluster')[$i];
                $this->M_data->insert($rangking, 'cluster_import');
            }

            $this->session->set_flashdata('berhasil', 'Perhitungan Selesai');
            redirect(base_url('klasterisasi/hitung2/'.$id));
        }

    }

    public function delete($id) 
    {
        $where = array('id' => $id);
        $delete = $this->M_data->delete('klasterisasi_import', $where);
        if ($delete) {
            $this->session->set_flashdata('berhasil', 'klasterisasi berhasil dihapus');
            redirect(base_url('klasterisasi/data_import'));
        } else {
            $this->session->set_flashdata('gagal', 'klasterisasi gagal dihapus');
            redirect(base_url('klasterisasi/data_import'));
        }
    }
}
