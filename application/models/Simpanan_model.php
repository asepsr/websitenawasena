<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Simpanan_model extends CI_Model
{
    public function getAllSimpanan()
    {
        $query = $this->db->query("SELECT * FROM simpanan s JOIN anggota a ON s.id_anggota = a.id_anggota");
        return $query->result_array();
    }

    public function getSimpananById($id, $anggotaId = null)
    {
        $this->db->from('simpanan s')
            ->join('anggota a', 's.id_anggota = a.id_anggota')
            ->where('s.id_simpanan', $id);

        if ($anggotaId !== null) {
            $this->db->where('s.id_anggota', $anggotaId);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getAllSetoran()
    {
        $query = $this->db->query("SELECT * FROM simpanan_detail sd  JOIN pegawai p ON sd.id_pegawai = p.id_pegawai JOIN simpanan s ON s.id_simpanan = sd.id_simpanan JOIN anggota a ON s.id_anggota = a.id_anggota");
        return $query->result_array();
    }

    public function tambahSimpananPokok()
    {
        $data = [
            'id_anggota' => htmlspecialchars($this->input->post('id_anggota', true)),
            'jumlah_simpanan_pokok' => htmlspecialchars($this->input->post('jumlah_simpanan_pokok', true)),
            'jumlah_simpanan_wajib' => 0
        ];
        $this->db->insert('simpanan', $data);
    }

    public function getSetoranById($id, $anggotaId = null)
    {
        $this->db->from('simpanan_detail sd')
            ->join('simpanan s', 'sd.id_simpanan = s.id_simpanan')
            ->join('anggota a', 's.id_anggota = a.id_anggota')
            ->join('pegawai p', 'sd.id_pegawai = p.id_pegawai')
            ->where('sd.id_simpanan', $id)
            ->order_by('sd.tanggal_setor_tunai', 'ASC');

        if ($anggotaId !== null) {
            $this->db->where('s.id_anggota', $anggotaId);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getSetoranByIdsetoran($id)
    {
        $query = $this->db->query("SELECT * FROM simpanan_detail sd JOIN simpanan s ON sd.id_simpanan = s.id_simpanan JOIN anggota a ON s.id_anggota = a.id_anggota JOIN pegawai p on sd.id_pegawai = p.id_pegawai WHERE sd.id_simpanan_detail = ?", array($id));
        return $query->result_array();
    }

    public function tambahSetoranSimpananWajib()
    {
        $id_simpanan = $this->input->post('id_simpanan');
        $jumlah_setor_tunai = $this->input->post('jumlah_setor_tunai');
        $date = date('Y-m-d');
        $data = [
            'id_simpanan' => $id_simpanan,
            'id_pegawai' => $this->session->userdata('id_pegawai'),
            'jumlah_setor_tunai' => $jumlah_setor_tunai,
            'tanggal_setor_tunai' => $date
        ];
        $this->db->insert('simpanan_detail', $data);

        $data1 = $this->db->query("SELECT * FROM simpanan WHERE id_simpanan = ?", array($id_simpanan));
        $result = $data1->row_array();
        if (!$result) {
            return false;
        }
        $jumlah_simpanan_wajib = $result['jumlah_simpanan_wajib'];
        $tambahSimpananWajib = $jumlah_setor_tunai + $jumlah_simpanan_wajib;
        $data = [
            "jumlah_simpanan_wajib" => $tambahSimpananWajib
        ];
        $this->db->where('id_simpanan', $id_simpanan);
        $this->db->update('simpanan', $data);
    }

    public function terimaAksiPenghapusanSetoran($id)
    {
        $getIdSimpanandetail = $this->db->query("SELECT * FROM aksi a JOIN simpanan_detail sd ON a.id_data_kategori = sd.id_simpanan_detail WHERE a.id_aksi = ?", array($id));
        $result = $getIdSimpanandetail->row_array();
        if (!$result) {
            return false;
        }
        $id_simpanan_detail = $result['id_data_kategori'];
        $jumlah_setoran = $result['jumlah_setor_tunai'];

        $getJumlahSimpananWajib = $this->db->query("SELECT * FROM simpanan_detail sd JOIN simpanan s ON sd.id_simpanan = s.id_simpanan WHERE sd.id_simpanan_detail = ?", array($id_simpanan_detail));
        $result = $getJumlahSimpananWajib->row_array();
        if (!$result) {
            return false;
        }
        $jumlah_simpanan_wajib = $result['jumlah_simpanan_wajib'];
        $id_simpanan = $result['id_simpanan'];
        $hasilAkhirSimpananWajib = $jumlah_simpanan_wajib - $jumlah_setoran;
        $data2 = [
            'jumlah_simpanan_wajib' => $hasilAkhirSimpananWajib
        ];
        $this->db->where('id_simpanan', $id_simpanan);
        $this->db->update('simpanan', $data2);

        $this->db->where('id_simpanan_detail', $id_simpanan_detail);
        $this->db->delete('simpanan_detail');

        $this->db->where('id_aksi', $id);
        $this->db->delete('aksi');
        return true;
    }

    public function tolakAksiPenghapusanSetoran($id)
    {
        $this->db->where('id_aksi', $id);
        $this->db->delete('aksi');
    }

    public function cetakPdf($id, $anggotaId = null)
    {
        $this->db->from('simpanan_detail sd')
            ->join('simpanan s', 'sd.id_simpanan = s.id_simpanan')
            ->join('anggota a', 's.id_anggota = a.id_anggota')
            ->join('pegawai p', 'sd.id_pegawai = p.id_pegawai')
            ->where('sd.id_simpanan_detail', $id);

        if ($anggotaId !== null) {
            $this->db->where('s.id_anggota', $anggotaId);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getAllSetoranDetail()
    {
        $query = $this->db->query("SELECT * FROM simpanan_detail sd JOIN simpanan s ON sd.id_simpanan = s.id_simpanan JOIN anggota a ON s.id_anggota = a.id_anggota JOIN pegawai p on sd.id_pegawai = p.id_pegawai");
        return $query->result_array();
    }

    public function getSetoranByDate($startDate, $endDate)
    {
        $query = $this->db->query("SELECT * FROM simpanan_detail sd JOIN simpanan s ON sd.id_simpanan = s.id_simpanan JOIN anggota a ON s.id_anggota = a.id_anggota JOIN pegawai p on sd.id_pegawai = p.id_pegawai WHERE sd.tanggal_setor_tunai BETWEEN ? AND ?", array($startDate, $endDate));
        return $query->result_array();
    }

    public function hapusSetoran()
    {
        $data = [
            'id_data_kategori' => $this->input->post('id_simpanan_detail'),
            'tanggal_aksi' => date('d-m-Y'),
            'pesan_aksi' => $this->input->post('pesan_aksi'),
            'nama_pegawai' => $this->session->userdata('nama_pegawai'),
            'kategori_aksi' => 'Hapus Setoran'
        ];
        $this->db->insert('aksi', $data);
    }

    public function getSimpananByIdAnggota($id)
    {
        $query = $this->db->query("SELECT * FROM simpanan s 
                                JOIN anggota a ON s.id_anggota = a.id_anggota 
                                WHERE s.id_anggota = ?", array($id));
        return $query->result_array();
    }

    public function requestPenarikan($anggotaId)
    {
        $idSimpanan = $this->input->post('id_simpanan');
        $nominal = $this->input->post('nominal_total_penarikan');
        if (!is_numeric($nominal) || (float) $nominal <= 0) {
            return false;
        }

        $ownedSimpanan = $this->db
            ->where('id_simpanan', $idSimpanan)
            ->where('id_anggota', $anggotaId)
            ->limit(1)
            ->get('simpanan')
            ->row_array();
        if (!$ownedSimpanan) {
            return false;
        }

        $data = [
            'id_simpanan' => $idSimpanan,
            'tanggal_permintaan_penarikan' => date('Y-m-d'),
            'nominal_total_penarikan' => $nominal,
            'pesan' => 'Belum terdapat pesan'
        ];
        return $this->db->insert('penarikan_simpanan', $data);
    }

    public function verifikasiPenarikan()
    {
        $status = $this->input->post('verifikasi_pegawai');
        if ($status == "Verifikasi Diterima") {
            $data = [
                "verifikasi_pegawai" => $status,
                "total_akhir_simpanan" => $this->input->post('total_akhir_simpanan'),
                "pesan" => 'Verifikasi Diterima Pegawai, Menunggu Verifikasi Admin'
            ];
        } else if ($status == "Verifikasi Ditolak") {
            $data = [
                "verifikasi_pegawai" => $status,
                "verifikasi_admin" => "Verifikasi Ditolak",
                "status_penarikan" => "Verifikasi Ditolak",
                "pesan" => $this->input->post('pesan')
            ];
        }

        $this->db->where('id_penarikan', $this->input->post('id_penarikan'));
        $this->db->update('penarikan_simpanan', $data);
    }
    public function getAllPenarikan()
    {
        $query = $this->db->query("SELECT * FROM penarikan_simpanan ps 
                                JOIN simpanan s ON ps.id_simpanan = s.id_simpanan
                                JOIN anggota a ON a.id_anggota = s.id_anggota");
        return $query->result_array();
    }
    public function getPenarikanSimpananById($id)
    {
        $query = $this->db->query("SELECT * FROM penarikan_simpanan ps 
                                JOIN simpanan s ON ps.id_simpanan = s.id_simpanan
                                JOIN anggota a ON a.id_anggota = s.id_anggota
                                WHERE ps.id_penarikan = ?", array($id));
        return $query->result_array();
    }

    public function ubahStatusSimpanan()
    {
        $status = $this->input->post('status_simpanan');
        $id_anggota = $this->input->post('id_anggota');

        if ($status != "Sudah Ditarik") {
            $data = [
                "status_simpanan" => $status
            ];
        } else {
            $data = [
                "status_simpanan" => $status
            ];

            $data2 = [
                "status_anggota" => "Dinonaktifkan"
            ];
            $this->db->where('id_anggota', $id_anggota);
            $this->db->update('anggota', $data2);
        }
        $this->db->where('id_simpanan', $this->input->post('id_simpanan'));
        $this->db->update('simpanan', $data);
    }
    public function verifikasiPenarikanByAdmin()
    {
        $status = $this->input->post('verifikasi_admin');
        if ($status == "Verifikasi Diterima") {
            $data = [
                "verifikasi_admin" => $status,
                "status_penarikan" => "Diterima",
                "pesan" => 'Pengajuan telah diverifikasi dan diterima, anda bisa mengambil uang simpanan di koperasi'
            ];
        } else if ($status == "Verifikasi Ditolak") {
            $data = [
                "verifikasi_admin" => $status,
                "status_penarikan" => "Verifikasi Ditolak",
                "pesan" => $this->input->post('pesan')
            ];
        }

        $this->db->where('id_penarikan', $this->input->post('id_penarikan'));
        $this->db->update('penarikan_simpanan', $data);
    }
  
    public function getRiwayatPenarikanByAnggota($id)
    {
        $query = $this->db->query("SELECT * FROM penarikan_simpanan ps 
                                JOIN simpanan s ON ps.id_simpanan = s.id_simpanan
                                JOIN anggota a ON a.id_anggota = s.id_anggota
                                WHERE s.id_anggota = ?", array($id));
        return $query->result_array();
    }
}
