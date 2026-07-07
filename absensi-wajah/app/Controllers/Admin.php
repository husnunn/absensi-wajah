<?php

namespace App\Controllers;
use App\Models\SiswaModel; 
use App\Models\PresensiModel;

class Admin extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $hariIni = date('Y-m-d');

        $totalHadir = $db->table('presensi')->where('tanggal', $hariIni)->where('status', 'Hadir')->countAllResults();
        $totalIzinSakit = $db->table('presensi')->where('tanggal', $hariIni)->whereIn('status', ['Izin', 'Sakit'])->countAllResults();
        $totalAlfa = $db->table('presensi')->where('tanggal', $hariIni)->where('status', 'Alfa')->countAllResults();

        $totalSiswa = $db->table('siswa')->countAllResults();
        $totalBelumAbsen = $totalSiswa - ($totalHadir + $totalIzinSakit + $totalAlfa);
        if ($totalBelumAbsen < 0) $totalBelumAbsen = 0; 

        $listPresensi = $db->table('presensi')
                           ->select('presensi.*, siswa.nama, siswa.kelas')
                           ->join('siswa', 'siswa.nisn = presensi.nisn', 'left')
                           ->where('presensi.tanggal', $hariIni)
                           ->orderBy('presensi.waktu', 'DESC')
                           ->get()
                           ->getResultArray();

        $data = [
            'totalHadir'       => $totalHadir,
            'totalIzinSakit'  => $totalIzinSakit,
            'totalAlfa'        => $totalAlfa,
            'totalBelumAbsen' => $totalBelumAbsen, 
            'listPresensi'     => $listPresensi
        ];

        return view('admin/dashboard', $data); 
    }

    public function siswa()
    {
        return view('admin/siswa');
    }

    public function ambil_list_kelas()
    {
        $db = \Config\Database::connect();
        $list = $db->table('siswa')
                   ->select('kelas')
                   ->distinct()
                   ->where('kelas !=', '')
                   ->orderBy('kelas', 'ASC')
                   ->get()
                   ->getResultArray();
        
        $res = [];
        foreach ($list as $row) {
            $res[] = $row['kelas'];
        }
        return $this->response->setJSON($res);
    }

    public function ajax_list_siswa()
    {
        $request = \Config\Services::request();
        $db = \Config\Database::connect();
        
        $search = $request->getPost('search')['value'] ?? '';
        $start = $request->getPost('start') ?? 0;
        $length = $request->getPost('length') ?? 10;
        $kelasFilter = $request->getPost('kelas') ?? '';

        $builder = $db->table('siswa');
        
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('nama', $search)
                    ->orLike('nisn', $search)
                    ->groupEnd();
        }

        if (!empty($kelasFilter)) {
            $builder->where('kelas', $kelasFilter);
        }

        $totalFiltered = $builder->countAllResults(false);
        $dataSiswa = $builder->orderBy('nama', 'ASC')->get($length, $start)->getResultArray();
        $totalData = $db->table('siswa')->countAllResults();

        $data = [];
        $no = $start + 1;

        foreach ($dataSiswa as $siswa) {
            if (!empty($siswa['vektor_wajah'])) {
                $status_wajah = '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Sudah Registrasi</span>';
                $btn_wajah = '<button data-url="'.site_url('admin/hapus_wajah/'.$siswa['nisn']).'" class="btn btn-warning btn-sm btn-hapus-wajah text-dark fw-bold me-1"><i class="fas fa-portrait"></i> Hapus Wajah</button>';
            } else {
                $status_wajah = '<span class="badge bg-danger"><i class="fas fa-times-circle"></i> Belum Registrasi</span>';
                $btn_wajah = '<button data-url="'.site_url('admin/registrasi-wajah/'.$siswa['nisn']).'" class="btn bg-light border-secondary btn-sm btn-reg-wajah text-dark fw-bold me-1"><i class="fas fa-camera"></i> Reg Wajah</button>';
            }

            $aksi = '<div class="aksi-container">'
                  . $btn_wajah
                  . '<a href="'.site_url('admin/edit-siswa/'.$siswa['nisn']).'" class="btn btn-info btn-sm fw-bold text-white me-1"><i class="fas fa-edit"></i> Edit</a>'
                  . '<button data-url="'.site_url('admin/hapus-siswa/'.$siswa['nisn']).'" class="btn btn-danger btn-sm btn-hapus-siswa fw-bold"><i class="fas fa-trash"></i> Hapus</button>'
                  . '</div>';

            $row = [
                $no++,
                $siswa['nisn'],
                $siswa['nama'],
                $siswa['kelas'],
                $siswa['nomor_wa'] ?: '-',
                $status_wajah,
                $aksi
            ];
            $data[] = $row;
        }

        return $this->response->setJSON([
            "draw" => intval($request->getPost('draw')),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalFiltered,
            "data" => $data
        ]);
    }

    public function presensi()
    {
        $db = \Config\Database::connect();
        
        $tglMulai   = $this->request->getGet('tgl_mulai');
        $tglSelesai = $this->request->getGet('tgl_selesai');
        $kelas      = $this->request->getGet('kelas');

        $builder = $db->table('presensi')
                      ->select('presensi.*, siswa.nama, siswa.kelas')
                      ->join('siswa', 'siswa.nisn = presensi.nisn', 'left');

        if (!empty($tglMulai)) {
            $builder->where('presensi.tanggal >=', $tglMulai);
        }
        
        if (!empty($tglSelesai)) {
            $builder->where('presensi.tanggal <=', $tglSelesai);
        }
        
        if (!empty($kelas)) {
            $builder->where('siswa.kelas', $kelas);
        }

        $builder->orderBy('presensi.tanggal', 'DESC')->orderBy('presensi.waktu', 'DESC');
                
        $data['presensi'] = $builder->get()->getResultArray();
        $data['daftar_kelas'] = $db->table('siswa')->select('kelas')->distinct()->where('kelas !=', '')->orderBy('kelas', 'ASC')->get()->getResultArray();
        $data['filter_tgl_mulai']   = $tglMulai;
        $data['filter_tgl_selesai'] = $tglSelesai;
        $data['filter_kelas']       = $kelas;
        
        return view('admin/presensi', $data);
    }

    public function tambah_siswa()
    {
        return view('admin/tambah_siswa');
    }

    public function simpan_siswa()
    {
        $siswaModel = new SiswaModel();
        
        $data = [
            'nisn'          => $this->request->getPost('nisn'),
            'nama'          => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'kelas'         => $this->request->getPost('kelas'),
            'nomor_wa'      => $this->request->getPost('nomor_wa'),
        ];
        
        $berhasil = $siswaModel->insert($data);
        
        if ($this->request->isAJAX()) {
            if ($berhasil) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data ananda ' . $data['nama'] . ' berhasil ditambahkan!']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan data siswa.']);
            }
        }
        
        return redirect()->to(site_url('admin/siswa'))->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function input_manual()
    {
        $siswaModel = new SiswaModel();
        $data['siswa'] = $siswaModel->findAll(); 
        return view('admin/input_manual', $data);
    }

    public function simpan_manual()
    {
        $presensiModel = new PresensiModel();
        
        $nisn = $this->request->getPost('nisn');
        $tanggal = $this->request->getPost('tanggal');

        $sudahAbsen = $presensiModel->where('nisn', $nisn)
                                    ->where('tanggal', $tanggal)
                                    ->first();

        if ($this->request->isAJAX()) {
            if ($sudahAbsen) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => 'Siswa tersebut sudah diinput/absen pada tanggal ini!'
                ]);
            }
            
            $data = [
                'nisn'       => $nisn,
                'tanggal'    => $tanggal,
                'waktu'      => date('H:i:s'), 
                'status'     => $this->request->getPost('status'),
                'keterangan' => $this->request->getPost('keterangan'),
            ];
            
            $presensiModel->insert($data);
            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Data presensi berhasil dicatat!'
            ]);
        }

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Siswa tersebut sudah melakukan presensi pada tanggal ini!');
        }
        $data = [
            'nisn'       => $nisn,
            'tanggal'    => $tanggal,
            'waktu'      => date('H:i:s'), 
            'status'     => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];
        $presensiModel->insert($data);
        return redirect()->to(site_url('admin/presensi'))->with('success', 'Presensi berhasil dicatat!');
    }

    public function registrasi_wajah($nisn)
    {
        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('nisn', $nisn)->first(); 
        if (!$siswa) return redirect()->to(site_url('admin/siswa'));
        
        $data['siswa'] = $siswa;
        return view('admin/registrasi_wajah', $data);
    }

    public function simpan_vektor()
    {
        $nisn = $this->request->getPost('nisn');
        $vektor_wajah = $this->request->getPost('vektor_wajah');
        $siswaModel = new \App\Models\SiswaModel();
        $berhasil = $siswaModel->where('nisn', $nisn)->set(['vektor_wajah' => $vektor_wajah])->update();

        if ($berhasil) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }

    public function get_semua_vektor()
    {
        $siswaModel = new \App\Models\SiswaModel();
        $dataSiswa = $siswaModel->where('vektor_wajah IS NOT NULL')->where('vektor_wajah !=', '')->findAll();
        return $this->response->setJSON($dataSiswa);
    }

    public function catat_kehadiran()
    {
        $nisn = $this->request->getPost('nisn');
        $hariIni = date('Y-m-d');
        $jamIni  = date('H:i:s');
        $db = \Config\Database::connect();
        $tabelAbsen = $db->table('presensi'); 
        $setting = $db->table('setting_presensi')->where('id', 1)->get()->getRowArray();

        if (!$setting) {
            $setting = ['jam_mulai' => '05:30:00', 'jam_selesai' => '07:00:00', 'status_manual' => 'otomatis', 'pesan_wa' => "Hadir: *{nama}*, Jam: {jam}, Status: *{status}*."];
        }

        if ($setting['status_manual'] === 'tutup') return $this->response->setJSON(['status'  => 'error', 'message' => '⚠️ Presensi telah DITUTUP oleh Administrator!']);

        if ($setting['status_manual'] === 'otomatis') {
            if ($jamIni < $setting['jam_mulai'] || $jamIni > $setting['jam_selesai']) {
                $jamBuka   = substr($setting['jam_mulai'], 0, 5);
                $jamTutup  = substr($setting['jam_selesai'], 0, 5);
                return $this->response->setJSON(['status' => 'error', 'message' => "❌ Absen Belum Dibuka / Sudah Ditutup! (Jam Aktif: $jamBuka - $jamTutup)"]);
            }
        }

        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('nisn', $nisn)->first();

        if (!$siswa) return $this->response->setJSON(['status' => 'error', 'message' => 'Data identitas siswa tidak ditemukan!']);

        $sudahAbsen = $tabelAbsen->where('nisn', $nisn)->where('tanggal', $hariIni)->countAllResults();
        if ($sudahAbsen > 0) return $this->response->setJSON(['status' => 'already', 'message' => 'Anda sudah melakukan absensi hari ini!']);

        $statusPresensi = 'Hadir';
        $dataData = ['nisn' => $nisn, 'tanggal' => $hariIni, 'waktu' => $jamIni, 'status' => $statusPresensi, 'keterangan' => '-'];
        $berhasil = $tabelAbsen->insert($dataData);

        if ($berhasil) {
            $nomor_wa_ortu = $siswa['nomor_wa']; 
            if (!empty($nomor_wa_ortu)) {
                $jam_hadir = date('H:i', strtotime($jamIni));
                $pesanFinal = str_replace(['{nama}', '{nisn}', '{jam}', '{status}'], [$siswa['nama'], $siswa['nisn'], $jam_hadir, $statusPresensi], $setting['pesan_wa']);
                $this->kirim_wa($nomor_wa_ortu, $pesanFinal);
            }
            return $this->response->setJSON(['status' => 'success', 'presensi_status' => $statusPresensi]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data presensi ke database.']);
        }
    }

    public function update_presensi()
    {
        $presensiModel = new \App\Models\PresensiModel();
        $id = $this->request->getPost('id');
        $data = ['status' => $this->request->getPost('status'), 'keterangan' => $this->request->getPost('keterangan')];
        $presensiModel->update($id, $data);
        return redirect()->to(site_url('admin/presensi'))->with('success', 'Data presensi berhasil diperbarui!');
    }

    public function hapus_presensi($id)
    {
        $presensiModel = new \App\Models\PresensiModel();
        $presensiModel->delete($id);
        return redirect()->to(site_url('admin/presensi'))->with('success', 'Data presensi berhasil dihapus!');
    }

    public function export_excel()
    {
        $db = \Config\Database::connect();
        $tglMulai = $this->request->getGet('tgl_mulai');
        $tglSelesai = $this->request->getGet('tgl_selesai');
        $kelas = $this->request->getGet('kelas');

        $builder = $db->table('presensi')
                      ->select('presensi.*, siswa.nama, siswa.kelas')
                      ->join('siswa', 'siswa.nisn = presensi.nisn', 'left')
                      ->where('presensi.tanggal >=', $tglMulai)
                      ->where('presensi.tanggal <=', $tglSelesai);

        if (!empty($kelas)) $builder->like('siswa.kelas', $kelas);
        
        $builder->orderBy('presensi.tanggal', 'ASC')->orderBy('presensi.waktu', 'ASC');
        $dataPresensi = $builder->get()->getResultArray();
        $filename = 'Laporan_Presensi_SMPDU5_' . date('Ymd') . '.csv';

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: text/csv; charset=UTF-8");

        $file = fopen('php://output', 'w');
        fputs($file, "\xEF\xBB\xBF");
        fputcsv($file, array("No", "Tanggal", "Waktu Scan", "NISN", "Nama Siswa", "Kelas", "Status", "Keterangan"), ',');
        
        $no = 1;
        foreach ($dataPresensi as $row) {
            fputcsv($file, array($no++, date('d-m-Y', strtotime($row['tanggal'])), $row['waktu'] . ' WIB', "'" . $row['nisn'], strtoupper($row['nama']), $row['kelas'], $row['status'], $row['keterangan'] ?: '-'), ',');
        }
        fclose($file);
        exit; 
    }

    public function getLiveStats()
    {
        $db = \Config\Database::connect();
        $hariIni = date('Y-m-d');

        $totalHadir = $db->table('presensi')->where('tanggal', $hariIni)->where('status', 'Hadir')->countAllResults();
        $totalIzinSakit = $db->table('presensi')->where('tanggal', $hariIni)->whereIn('status', ['Izin', 'Sakit'])->countAllResults();
        $totalAlfa = $db->table('presensi')->where('tanggal', $hariIni)->where('status', 'Alfa')->countAllResults();
        
        $totalSiswa = $db->table('siswa')->countAllResults();
        $totalBelumAbsen = $totalSiswa - ($totalHadir + $totalIzinSakit + $totalAlfa);
        if ($totalBelumAbsen < 0) $totalBelumAbsen = 0;

        $listPresensi = $db->table('presensi')->select('presensi.*, siswa.nama, siswa.kelas')->join('siswa', 'siswa.nisn = presensi.nisn')->where('presensi.tanggal', $hariIni)->orderBy('presensi.waktu', 'DESC')->get()->getResultArray();

        return $this->response->setJSON(['hadir' => $totalHadir, 'izin_sakit' => $totalIzinSakit, 'alfa' => $totalAlfa, 'belum_absen' => $totalBelumAbsen, 'listPresensi' => $listPresensi]);
    }

    public function edit_siswa($nisn)
    {
        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('nisn', $nisn)->first();
        if (!$siswa) return redirect()->to(site_url('admin/siswa'))->with('error', 'Data siswa tidak ditemukan!');
        
        $data['siswa'] = $siswa;
        return view('admin/edit_siswa', $data);
    }

    public function update_siswa()
    {
        $siswaModel = new SiswaModel();
        $nisn = $this->request->getPost('nisn');
        
        $data = [
            'nama'          => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'kelas'         => $this->request->getPost('kelas'),
            'nomor_wa'      => $this->request->getPost('nomor_wa'),
        ];
        
        $siswaModel->where('nisn', $nisn)->set($data)->update();
        return redirect()->to(site_url('admin/siswa'))->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function hapus_siswa($nisn)
    {
        $db = \Config\Database::connect();
        $db->table('presensi')->where('nisn', $nisn)->delete();
        $siswaModel = new SiswaModel();
        $siswaModel->where('nisn', $nisn)->delete();

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data siswa beserta riwayat presensinya berhasil dihapus permanen!']);
    }

    public function cek_nisn()
    {
        $nisn = $this->request->getPost('nisn');
        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('nisn', $nisn)->first();
        if ($siswa) return $this->response->setJSON(['status' => 'exist', 'message' => '⚠️ NISN ini sudah terdaftar atas nama: ' . $siswa['nama']]);
        return $this->response->setJSON(['status' => 'available']);
    }

    public function hapus_wajah($nisn)
    {
        $siswaModel = new \App\Models\SiswaModel();
        $siswaModel->where('nisn', $nisn)->set(['vektor_wajah' => null])->update();
        return $this->response->setJSON(['status' => 'success', 'message' => 'Data wajah berhasil dihapus! Silakan registrasi ulang.']);
    }

    private function kirim_wa($nomor_tujuan, $pesan)
    {
        $token = 'JyRa3TE2Npxr6uqUgZc4'; 
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('target' => $nomor_tujuan, 'message' => $pesan, 'countryCode' => '62'),
            CURLOPT_HTTPHEADER => array("Authorization: $token"),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function setting()
    {
        $db = \Config\Database::connect();
        $data['setting'] = $db->table('setting_presensi')->where('id', 1)->get()->getRowArray();
        $data['title'] = 'Pengaturan Presensi - Admin';
        return view('admin/setting', $data); 
    }

    public function simpan_setting()
    {
        $db = \Config\Database::connect();
        $db->table('setting_presensi')->where('id', 1)->update([
            'jam_mulai'     => $this->request->getPost('jam_mulai'),
            'jam_selesai'   => $this->request->getPost('jam_selesai'),
            'status_manual' => $this->request->getPost('status_manual'),
            'pesan_wa'      => $this->request->getPost('pesan_wa'),
        ]);
        return redirect()->to(site_url('admin/setting'))->with('success', 'Pengaturan berhasil diperbarui!');
    }
}