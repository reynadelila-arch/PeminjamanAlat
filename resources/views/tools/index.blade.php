<x-app-layout>
    <div class="py-10 px-6 max-w-screen-2xl mx-auto text-slate-700">

        {{-- SEARCH + TAMBAH ALAT --}}
        <div class="bg-white p-4 mb-8 rounded-xl shadow-sm border border-slate-200">
            <div class="flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="relative w-full sm:w-80">
                    <input type="text" id="searchInput"
                           placeholder="Cari alat..."
                           class="w-full pl-10 pr-4 py-2 rounded-lg
                                  bg-white border border-slate-200
                                  text-slate-700 placeholder-slate-400
                                  focus:outline-none focus:ring-2 focus:ring-[#78A3EB] shadow-sm">

                    <svg class="absolute left-3 top-2.5 h-5 w-5 text-slate-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('tools.create') }}"
                       class="px-5 py-2 rounded-lg bg-[#78A3EB] hover:bg-[#5b8ee6] text-white text-sm font-semibold shadow transition whitespace-nowrap">
                        ➕ Tambah Alat
                    </a>
                @endif
            </div>
        </div>

        {{-- GRID ALAT --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($tools as $tool)
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden tool-card relative">

                {{-- STATUS BADGE --}}
                <div class="absolute top-3 left-3 z-10">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($tool->status === 'available') bg-green-100 text-green-600
                        @elseif($tool->status === 'borrowed') bg-yellow-100 text-yellow-600
                        @elseif($tool->status === 'maintenance') bg-red-100 text-red-600
                        @else bg-gray-100 text-gray-600
                        @endif">
                        {{ ucfirst($tool->status) }}
                    </span>
                </div>

                {{-- IMAGE --}}
                <div class="relative h-52 bg-slate-100">
                    @if($tool->photo)
                        <img src="{{ asset('storage/'.$tool->photo) }}"
                             class="h-full w-full object-cover">
                    @else
                        <div class="flex items-center justify-center h-full text-slate-400 text-sm">
                            Tidak ada foto
                        </div>
                    @endif

                    <div class="absolute bottom-3 right-3 bg-black/70 text-white px-2 py-1 rounded text-xs">
                        Stok: {{ $tool->stock_available }}/{{ $tool->stock_total }}
                    </div>
                </div>

                {{-- CONTENT --}}
                <div class="p-5">

                    <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-600">
                        {{ $tool->category->name ?? 'Uncategorized' }}
                    </span>

                    <h3 class="font-bold text-lg mt-2 text-slate-800">
                        {{ $tool->name }}
                    </h3>

                    <p class="text-xs text-slate-400 mb-2">
                        Kode: {{ $tool->code }}
                    </p>

                    <p class="font-bold text-lg mb-4 text-[#78A3EB]">
                        Rp {{ number_format($tool->rental_price,0,',','.') }}/hari
                    </p>

                    {{-- ACTION --}}
                    <div class="space-y-2">

                        {{-- DETAIL --}}
                        <a href="{{ route('tools.show', $tool->id) }}"
                           class="block w-full border border-[#78A3EB] text-[#78A3EB]
                                  hover:bg-[#78A3EB] hover:text-white
                                  py-2.5 rounded-lg text-center transition">
                            Lihat Detail
                        </a>

                        {{-- PINJAM 
                        @if($tool->status === 'available' && $tool->stock_available > 0)
                            <a href="{{ route('rentals.create', ['tool_id' => $tool->id]) }}"
                               class="block w-full bg-[#78A3EB] hover:bg-[#5b8ee6]
                                      text-white py-2.5 rounded-lg text-center transition">
                                Pinjam Sekarang
                            </a>
                        @else
                            <button disabled
                                class="w-full bg-slate-200 text-slate-400
                                       py-2.5 rounded-lg cursor-not-allowed">
                                Tidak Tersedia
                            </button>
                        @endif --}}

                        {{-- ADMIN ACTION --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t">

                            <a href="{{ route('tools.edit', $tool) }}"
                               class="py-2 rounded-lg text-sm text-center
                                      bg-slate-100 hover:bg-slate-200
                                      text-slate-600 transition">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('tools.destroy', $tool) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full py-2 rounded-lg text-sm
                                           bg-red-100 text-red-600 hover:bg-red-200 transition">
                                    Hapus
                                </button>
                            </form>

                        </div>

                        {{-- TAMBAH STOK --}}
                        <a href="{{ route('tools.tambah-stok', $tool->id) }}"
                           class="block w-full py-2 rounded-lg text-sm text-center
                                  bg-green-100 text-green-700 hover:bg-green-200 transition">
                            ➕ Tambah Stok
                        </a>

                        @endif
                    </div>
                </div>
            </div>
            @empty
                <div class="col-span-full text-center py-16 text-slate-400">
                    Belum ada alat
                </div>
            @endforelse
        </div>
    </div>

    {{-- SEARCH SCRIPT --}}
    <script>
        document.getElementById('searchInput').addEventListener('input', function () {
            const q = this.value.toLowerCase()
            document.querySelectorAll('.tool-card').forEach(card => {
                card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none'
            })
        })
    </script>
</x-app-layout>