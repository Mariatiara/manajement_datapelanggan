<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function dashboard()
    {
        $total = Pegawai::count();

        $laki = Pegawai::where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan = Pegawai::where('jenis_kelamin', 'Perempuan')->count();

        $sd = Pegawai::where('pendidikan_terakhir', 'SD')->count();
        $smp = Pegawai::where('pendidikan_terakhir', 'SMP')->count();
        $sma = Pegawai::where('pendidikan_terakhir', 'SMA/SMK')->count();
        $d3 = Pegawai::where('pendidikan_terakhir', 'D3')->count();
        $s1 = Pegawai::where('pendidikan_terakhir', 'S1')->count();
        $s2 = Pegawai::where('pendidikan_terakhir', 'S2')->count();
        $s3 = Pegawai::where('pendidikan_terakhir', 'S3')->count();

        $usia1 = Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 25')->count();

$usia2 = Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 25 AND 35')->count();

$usia3 = Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 36 AND 45')->count();

$usia4 = Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 46 AND 55')->count();

$usia5 = Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) > 55')->count();

       return view('dashboard', compact(
    'total',
    'laki',
    'perempuan',
    'sd',
    'smp',
    'sma',
    'd3',
    's1',
    's2',
    's3',
    'usia1',
    'usia2',
    'usia3',
    'usia4',
    'usia5'
));
    }

    public function index()
    {
        $pegawai = Pegawai::all();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|min:3',
            'jenis_kelamin' => 'required',
            'pendidikan_terakhir' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        Pegawai::create($request->all());

        return redirect('/pegawai')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pegawai' => 'required|min:3',
            'jenis_kelamin' => 'required',
            'pendidikan_terakhir' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($request->all());

        return redirect('/pegawai')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect('/pegawai')->with('success', 'Data berhasil dihapus');
    }
}