<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\SchoolSetting;

class SettingController extends Controller
{
    /**
     * Halaman pengaturan
     */
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        $school = SchoolSetting::first();

        return view('admin.settings.index', compact('settings', 'school'));
    }

    /**
     * Update pengaturan umum (pagination, default search, dll)
     */
    public function update(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Pengaturan berhasil disimpan');
    }

    /**
     * Update identitas sekolah
     */
    public function updateSchool(Request $request)
    {
        $request->validate([
            'school_name'     => 'nullable|string',
            'school_address'  => 'nullable|string',
            'school_phone'    => 'nullable|string',
            'npsn'            => 'nullable|string',
            'academic_year'   => 'nullable|string',
        ]);

        SchoolSetting::updateOrCreate(
            ['id' => 1],
            $request->only([
                'school_name',
                'school_address',
                'school_phone',
                'npsn',
                'academic_year',
            ])
        );

        return back()->with('success', 'Identitas sekolah berhasil disimpan');
    }

    public function updateAppearance(Request $request)
    {
            // contoh sementara dulu
            // nanti bisa disimpan ke database / session

            return back()->with('success', 'Tampilan berhasil disimpan');
    }

}
