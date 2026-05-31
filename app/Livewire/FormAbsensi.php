<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Absensi;
use App\Models\Siswa;

class FormAbsensi extends Component
{
    public $absensiId;
    public $siswa_id;
    public $nama_siswa;
    public $tanggal;
    public $jam_masuk;
    public $jam_keluar;
    public $status = 'hadir';

    protected $rules = [
        'siswa_id'   => 'required',
        'tanggal'    => 'required|date',
        'jam_masuk'  => 'nullable',
        'jam_keluar' => 'nullable',
        'status'     => 'required|in:hadir,izin,sakit,alpha',
    ];

    /**
     * Dipanggil dari tombol edit di DataTable
     * editSiswa(siswaId, tanggal)
     */
    public function editSiswa($siswaId, $tanggal)
    {
        $siswa   = Siswa::findOrFail($siswaId);
        $absensi = Absensi::where('siswa_id', $siswaId)
            ->where('tanggal', $tanggal)
            ->first();

        $this->siswa_id   = $siswaId;
        $this->nama_siswa = $siswa->nama;
        $this->tanggal    = $tanggal;
        $this->jam_masuk  = $absensi?->jam_masuk ?? '';
        $this->jam_keluar = $absensi?->jam_keluar ?? '';
        $this->status     = $absensi?->status ?? 'hadir';
        $this->absensiId  = $absensi?->id;

        $this->dispatch('open-modal', id: 'modal-absensi');
    }

    public function save()
    {
        $this->validate();

        Absensi::updateOrCreate(
            ['siswa_id' => $this->siswa_id, 'tanggal' => $this->tanggal],
            [
                'jam_masuk'  => $this->jam_masuk  ?: null,
                'jam_keluar' => $this->jam_keluar ?: null,
                'status'     => $this->status,
            ]
        );

        $this->dispatch('close-modal');
        $this->dispatch('refreshDatatable');
        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Absensi ' . $this->nama_siswa . ' berhasil disimpan',
        ]);
    }

    public function render()
    {
        return view('livewire.form-absensi');
    }
}