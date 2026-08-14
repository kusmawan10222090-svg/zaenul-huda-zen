<?php

namespace App\Http\Controllers; 

use App\Models\CalonSantri; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FormulirController extends Controller
{
    public function simpanFormulir(Request $request)
    {
        // 1. VALIDASI DATA
        $validator = Validator::make($request->all(), [
            // I. Data Pribadi Santri
            'nama_lengkap'                      => 'required|string|max:255',
            'jenis_kelamin'                     => 'required|string',
            'agama'                             => 'required|string',
            'tempat_lahir'                      => 'required|string',
            'tanggal_lahir'                     => 'required|date',
            'cita_cita'                         => 'required|string',
            'hobi'                              => 'required|string',
            'nomor_kk'                          => 'required|string|min:15|max:20', 
            'nomor_nik'                         => 'required|string|min:15|max:20', 
            'jumlah_saudara'                    => 'required',
            'anak_ke'                           => 'required',
            'no_hp_santri'                      => 'required|string',
            'email_santri'                      => 'required|email',
            'asal_sekolah'                      => 'required|string',
            'tanggal_daftar_pesantren'          => 'required|date',
            'yang_membiayai'                    => 'required',

            // II. Alamat Domisili
            'provinsi'                          => 'required|string',
            'kabupaten_kota'                    => 'required|string',
            'kecamatan'                         => 'required|string',
            'desa_kelurahan'                    => 'required|string',
            'alamat_kampung'                    => 'required|string',
            'rt_rw'                             => 'required|string',

            // III. Data Ayah Kandung
            'nama_ayah'                         => 'required|string|max:255',
            'pekerjaan_ayah'                    => 'required|string',
            'penghasilan_rata_rata_perbulan'    => 'required',

            // IV. Data Ibu Kandung
            'nama_ibu'                          => 'required|string|max:255',
            'pekerjaan_ibu'                     => 'nullable|string',
            'penghasilan_perbulan'              => 'required',
            'nomor_hp_orang_tua'                => 'nullable|string',

            'upload_kartu_keluarga'             => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240', 
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('gagal', 'Proses simpan gagal. Mohon periksa kembali isian formulir Anda.');
        }

        $santriId = session('santri_id');
        if (!$santriId) {
            return redirect('/login-santri')->with('gagal', 'Silakan login terlebih dahulu, Bang.');
        }

        $santri = CalonSantri::find($santriId);
        if (!$santri) {
            return redirect('/login-santri')->with('gagal', 'Akun pendaftaran tidak ditemukan.');
        }

        $namaBerkasKK = $santri->upload_kartu_keluarga; 
        if ($request->hasFile('upload_kartu_keluarga')) {
            $file = $request->file('upload_kartu_keluarga');
            $folder = public_path('uploads/kk');
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }
            $namaBerkasKK = 'kk_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $namaBerkasKK);
        }

        // 2. PROSES UPDATE DATA KE DATABASE
        $santri->nama_lengkap               = $request->nama_lengkap; 
        $santri->jenis_kelamin              = strtoupper($request->jenis_kelamin); 
        $santri->agama                      = $request->agama;
        $santri->tempat_lahir               = $request->tempat_lahir;
        $santri->tanggal_lahir              = $request->tanggal_lahir;
        $santri->cita_cita                  = $request->cita_cita;
        $santri->hobi                       = $request->hobi;
        $santri->nomor_kk                   = preg_replace('/[^0-9]/', '', $request->nomor_kk); 
        $santri->nomor_nik                  = preg_replace('/[^0-9]/', '', $request->nomor_nik); 
        $santri->jumlah_saudara             = $request->jumlah_saudara;
        $santri->anak_ke                    = $request->anak_ke;
        $santri->no_hp_santri               = $request->no_hp_santri;
        $santri->email_santri               = $request->email_santri;
        $santri->asal_sekolah               = $request->asal_sekolah;
        $santri->tanggal_daftar_pesantren   = $request->tanggal_daftar_pesantren;
        $santri->yang_membiayai             = $request->yang_membiayai;

        $santri->provinsi                   = $request->provinsi;
        $santri->kabupaten_kota             = $request->kabupaten_kota;
        $santri->kecamatan                  = $request->kecamatan;
        $santri->desa_kelurahan             = $request->desa_kelurahan;
        $santri->alamat_kampung             = $request->alamat_kampung;
        $santri->rt_rw                      = $request->rt_rw;

        $santri->nama_ayah                  = $request->nama_ayah;
        $santri->pekerjaan_ayah             = $request->pekerjaan_ayah;
        $santri->penghasilan_rata_rata_perbulan = $request->penghasilan_rata_rata_perbulan;

        $santri->nama_ibu                   = $request->nama_ibu;
        $santri->pekerjaan_ibu              = $request->pekerjaan_ibu ?? '-';
        $santri->penghasilan_perbulan       = $request->penghasilan_perbulan;
        $santri->nomor_hp_orang_tua         = $request->nomor_hp_orang_tua ?? '-';
        $santri->upload_kartu_keluarga     = $namaBerkasKK;

        $santri->save();

        // 3. DIARAHKAN KE HALAMAN FORMULIR SUKSES (Ganti return redirect yang lama dengan ini)
        return redirect('/formulir-sukses')
            ->with('sukses', 'Data pendaftaran Anda berhasil disimpan dan diperbarui!')
            ->with('santri_nama', $santri->nama_lengkap);
    }
}