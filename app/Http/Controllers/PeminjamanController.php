<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // 1. INNER JOIN
    public function inner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.inner', compact('data'));
    }

    // 2. LEFT JOIN
    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.left', compact('data'));
    }

    // 3. EAGER LOADING
    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    // 4. HAS
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // 5. WITH COUNT
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    // ==================================
    // API JSON PERTEMUAN 10
    // ==================================

    // 1. API INNER JOIN
    public function apiInner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 2. API LEFT JOIN
    public function apiLeft()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 3. API RIGHT JOIN
    public function apiRight()
    {
        $data = Peminjaman::rightJoin(
            'anggota',
            'peminjaman.anggota_id',
            '=',
            'anggota.id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // 4. API ANGGOTA AKTIF
    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    // 5. API JUMLAH PEMINJAMAN
    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}