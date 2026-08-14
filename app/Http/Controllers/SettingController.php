<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    // Mengambil data untuk ditampilkan ke form admin
    public function edit()
    {
        $setting_array = DB::table('settings')->pluck('value', 'key')->toArray();
        $setting = (object) $setting_array;
        
        $status_saklar = DB::table('settings')
            ->where('key', 'status_pengumuman')
            ->value('value') ?? 'tutup';

        return view('admin.setting-pengumuman', compact('setting', 'status_saklar'));
    }

    // Mengolah data kiriman form saat tombol hijau diklik
    public function updateSaklar(Request $request)
    {
        $status_pengumuman = $request->has('status_pengumuman') ? 'buka' : 'tutup';
        
        DB::table('settings')->updateOrInsert(
            ['key' => 'status_pengumuman'],
            ['value' => $status_pengumuman]
        );

        // Mengotomatisasi penyimpanan seluruh input textarea ke DB
        foreach ($request->except(['_token', 'status_pengumuman']) as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return redirect()->back()->with('berhasil', 'Pengaturan pengumuman berhasil diperbarui!');
    }
}