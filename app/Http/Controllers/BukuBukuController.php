<?php

namespace App\Http\Controllers;

use App\Models\BukuBuku;
use Illuminate\Http\Request;

class BukuBukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $query =BukuBuku::query();

        $penulis = $request->penulis;
        $search = $request->search;
        

        if($request->filled('penulis') && $request->penulis !== 'Semua') {
            $query->where('penulis', $request->penulis);
        }

        if($request->filled('search')) {
            $query->where(function($q) use ($search){
                $q->where('judul', 'like', "%$search%");
            });
        }

        if($request->boolean('terbaru')){
            $query->orderBy('tgl_terbit', 'desc')->limit(5);
        } else {
            $query->orderBy('tgl_terbit', 'desc');
        }

        $data_buku = $query->get();
        // hitung statistik
        $totalBuku      = $data_buku->count();
        $totalHarga     = $data_buku->sum('harga');
        $hargaTertinggi = $data_buku->max('harga');
        $hargaTerendah  = $data_buku->min('harga');

        return view('bukubuku.index', compact(
            'data_buku',
            'totalBuku',
            'penulis',
            'search',
            'totalHarga',
            'hargaTertinggi',
            'hargaTerendah'
        ));


//     public function limaTerbaru()
//     {
//         $data_buku = BukuBuku::orderBy('tgl_terbit', 'desc')->take(5)->get();
//         return view('bukubuku.index', compact('data_buku'));
//     }

//     // 'Tere Liye', 'James Clear', 'Stephen R. Covey', 'Henry Manampiring', 'Iman Usman'
//     public function byTereLiye()
//     {
//         $data_buku = BukuBuku::where("penulis", "Tere Liye")->get();
//         return view("bukubuku.index", compact('data_buku'));
//     }
//     public function byJamesClear()
//     {
//         $data_buku = BukuBuku::where("penulis", "James Clear")->get();
//         return view("bukubuku.index", compact('data_buku'));
//     }
//     public function byStephen()
//     {
//         $data_buku = BukuBuku::where("penulis", "Stephen R. Covey")->get();
//         return view("bukubuku.index", compact('data_buku'));
//     }
//     public function byHenryManampiring()
//     {
//         $data_buku = BukuBuku::where("penulis", "Henry Manampiring")->get();
//         return view("bukubuku.index", compact('data_buku'));
//     }
//     public function byImanUsman()
//     {
//         $data_buku = BukuBuku::where("penulis", "Iman Usman")->get();
//         return view("bukubuku.index", compact('data_buku'));
//     }

//     // totalBuku totalHargaBuku hargaTertinggi hargaTerendah
//     //     public function statistik()
//     // {
//     //     $totalBuku     = BukuBuku::count();               // hitung total baris
//     //     $totalHarga    = BukuBuku::sum('harga');          // jumlah semua harga
//     //     $hargaTertinggi = BukuBuku::max('harga');         // nilai harga terbesar
//     //     $hargaTerendah  = BukuBuku::min('harga');         // nilai harga terkecil

//     //     return view('buku.statistik', compact(
//     //         'totalBuku',
//     //         'totalHarga',
//     //         'hargaTertinggi',
//     //         'hargaTerendah'
//     //     ));
    }
}
