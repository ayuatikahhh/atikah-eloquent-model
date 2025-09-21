<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PENUGASAN|AYU ATIKAH</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

</head>

<body class="justify-center py-10 px-20 bg-[#C5CDC1]">

    <div class="bg-[#F9F9F9] p-10 w-full max-w-6xl overflow-x:auto rounded-lg shadow-lg">
        <h2 class="text-center mb-5 text-4xl font-bold text-[#5F5F64]" style="font-family: 'Great Vibes', cursive;">
            Inventory Buku Ayu Atikah</h2>
        {{-- FILTER PENULIS --}}
        <div class="mx-4 my-2 relative">
            <div class="flex justify-between w-full">
                <form method="GET" action="{{ route('bukubuku') }}">
                    <input type="text" name="search" placeholder="Cari penulis..." value="{{ $search ?? '' }}"
                        class="px-2 py-1 w-100 bg-[#B898C1] rounded hover:bg-gray-100 focus:outline-none focus:ring-0">
                    <button type="submit"
                        class="bg-[#B898C1] ms-2 px-3 py-1 rounded hover:bg-gray-100 ease-in-out transition duration-200">Cari</button>
                </form>

                <button id="dropdownPenulis"
                    class="bg-[#B898C1] rounded px-2 py-1 hover:bg-gray-100 ease-in-out transition duration-200">⇅
                    Penulis</button>
                </form>
            </div>


            <div id="menuPenulis" class="absolute right-20 mt-0 w-40 text-black bg-white rounded shadow-lg hidden z-10">
                {{-- 'TereLiye', 'JamesClear', 'Stephen R. Covey', 'HenryManampiring', 'ImanUsman' --}}

                <a href="{{ route('bukubuku') }}" class="px-2 py-1 block right-20 hover:bg-gray-100">Semua Penulis</a>
                <a href="{{ route('bukubuku', ['penulis' => 'Tere Liye']) }}"
                    class="px-2 py-1 block right-20 hover:bg-gray-100">Tere
                    Liye</a>
                <a href="{{ route('bukubuku', ['penulis' => 'James Clear']) }}"
                    class="px-2 py-1 block right-20 hover:bg-gray-100">James
                    Clear</a>
                <a href="{{ route('bukubuku', ['penulis' => 'Stephen R. Covey']) }}"
                    class="px-2 py-1 block right-20 hover:bg-gray-100">Stephen
                    R. Covey</a>
                <a href="{{ route('bukubuku', ['penulis' => 'HenryManampiring']) }}"
                    class="px-2 py-1 block right-20 hover:bg-gray-100">Henry Manampiring</a>
                <a href="{{ route('bukubuku', ['penulis' => 'Iman Usman']) }}"
                    class="px-2 py-1 block right-20 hover:bg-gray-100">Iman
                    Usman</a>

            </div>
        </div>
        <table class="min-w-full border-collapse">
            <thead class="bg-[#9FB997] text-white">
                <tr>
                    <td class="py-3 px-4 font-bold text-center rounded-tl-lg">No</td>
                    <td class="py-3 px-4 font-bold text-center">Judul Buku</td>
                    {{-- PENULIS --}}
                    <td class="py-3 px-4 font-bold text-center">Penulis</td>


                    <td class="py-3 px-4 font-bold text-center">Penerbit</td>
                    <td class="py-3 px-4 font-bold text-center">Harga</td>

                    {{-- TANGGAL TERBIT --}}
                    <td class="py-3 px-4 font-bold text-center relative rounded-tr-lg">Terbit

                        <button id="dropdownTerbit" class="ml-2 text-sm px-1 py-1 bg-[#9FB997] text-white rounded">▾
                        </button>

                        <div id="menuTerbit"
                            class="absolute right-0 mt-2 w-32 text-black bg-white rounded shadow-lg hidden z-10">
                            <a href="{{ route('bukubuku', ['terbaru' => 1]) }}"
                                class="block px-2 hover:bg-gray-100 hover:rounded">5 Terbaru</a>
                        </div>
                    </td>


                </tr>
            </thead>
            <tbody>
                @if ($data_buku->isEmpty())
                    <tr>
                        <td colspan="6" class="py-4 text-center text-[#5F5F64]">
                            Data tidak ditemukan untuk pencarian: <strong>{{ $search ?? '-' }}</strong>
                        </td>
                    </tr>
                @else
                    @foreach ($data_buku as $buku)
                        <tr
                            class="hover:bg-white hover:shadow-lg hover:-translate-y-1 transition duration-200 ease-in-out">
                            <td class="py-2 px-4 text-center">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4">{{ $buku->judul }}</td>
                            <td class="py-2 px-4">{{ $buku->penulis }}</td>
                            <td class="py-2 px-4">{{ $buku->penerbit }}</td>
                            <td class="py-2 px-4">{{ 'Rp.' . number_format($buku->harga, 0, ',', '.') }}</td>
                            <td class="py-2 px-4">{{ $buku->tgl_terbit }}</td>

                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    {{-- totalBuku totalHargaBuku hargaTertinggi hargaTerendah --}}
    <div
        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10 bg-white p-10 mt-18 shadow-lg rounded-lg text-center font-bold">
        <div class="bg-[#A2C19B] hover:shadow-lg transition duration-200 ease-in-out p-5 rounded-2xl text-[#2F691D]">
            <p class="text-sm">Total buku</p>
            <h2 class="text-md">{{ $totalBuku }}</h2>
        </div>
        <div class="bg-[#FED099] hover:shadow-lg transition duration-200 ease-in-out p-5 rounded-2xl text-[#BD6308]">
            <p class="text-sm">Total harga semua buku</p>
            <h2 class="text-md">Rp {{ number_format($totalHarga, 0, ',', '.') }}</h2>
        </div>
        <div class="bg-[#B898C1] hover:shadow-lg transition duration-200 ease-in-out p-5 rounded-2xl text-[#644073]">
            <p class="text-sm">Harga tertinggi</p>
            <h2 class="text-md">Rp {{ number_format($hargaTertinggi, 0, ',', '.') }}</h2>
        </div>
        <div class="bg-[#C09A99] hover:shadow-lg transition duration-200 ease-in-out p-5 rounded-2xl text-[#733538]">
            <p class="text-sm">Harga terendah</p>
            <h2 class="text-md">Rp {{ number_format($hargaTerendah, 0, ',', '.') }}</h2>
        </div>
    </div>

</body>
<script>
    const btnTerbit = document.getElementById("dropdownTerbit");
    const menuTerbit = document.getElementById("menuTerbit");

    btnTerbit.addEventListener("click", () => {
        menuTerbit.classList.toggle("hidden");
    });

    document.addEventListener("click", (e) => {
        if (!btnTerbit.contains(e.target) && !menuTerbit.contains(e.target)) {
            menuTerbit.classList.add("hidden");
        }
    });

    const btnPenulis = document.getElementById("dropdownPenulis");
    const menuPenulis = document.getElementById("menuPenulis");

    btnPenulis.addEventListener("click", () => {
        menuPenulis.classList.toggle("hidden");
    });

    document.addEventListener("click", (e) => {
        if (!btnPenulis.contains(e.target) && !menuPenulis.contains(e.target)) {
            menuPenulis.classList.add("hidden");
        }
    });
</script>

</html>
