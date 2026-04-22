<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Informasi Rumah Impian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-[#f9f9f9] font-sans">

    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
        <!-- Kolom Gambar -->
        <div class="bg-cover bg-center hidden md:block"
            style="background-image: url('{{ asset('images/resource/customerpage.jpg') }}');"></div>

        <!-- Kolom Form -->
        <div class="flex items-center justify-center px-4 py-10">
            <form x-data="formRumahImpian()" @submit.prevent="submitForm"
                class="w-full max-w-2xl bg-white p-6 md:p-8 rounded-2xl shadow-lg" x-data="{
                    open: true,
                    selectedProvinsi: '',
                    kotaList: {
                        @foreach ($kotaList->groupBy('provinsi_id') as $provinsiId => $kotas)
                            {{ $provinsiId }}: [
                                @foreach ($kotas as $k)
                                    { id: {{ $k->id }}, name: '{{ $k->nama_kota }}' }{{ !$loop->last ? ',' : '' }} @endforeach
                    ] {{ !$loop->last ? ',' : '' }}
                    @endforeach
                },
                counts: {
                    @foreach ($ruanganList as $r)
                            {{ $r->id }}: 0{{ !$loop->last ? ',' : '' }} @endforeach
                }
                }"
                x-init="$watch('counts', () => updateHiddenInputs())">

                @csrf
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">

                <!-- Informasi Kontak -->
                <div
                    class="mb-6 p-6 border border-gray-100 rounded-xl shadow-sm bg-gradient-to-r from-white via-gray-50 to-white">
                    <h2 class="font-semibold text-gray-800 text-xl mb-4">Kami akan menghubungi Anda.</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-900 text-base font-medium">{{ $customer->panggilan }}
                                {{ $customer->name }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ $customer->email }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ $customer->no_telp }}</p>
                        </div>
                    </div>
                </div>

                <!-- Informasi Rumah Impian -->
                <div class="border border-gray-100 rounded-xl shadow-sm">
                    <button @click="open = !open"
                        class="w-full flex justify-between items-center px-5 py-3 bg-[#697A5A] text-white rounded-t-xl">
                        <h3 class="font-semibold text-base">Informasi rumah impian Anda <span
                                class="text-sm text-gray-200">(Optional)</span></h3>
                        <svg :class="{ 'transform rotate-180': open }" class="w-4 h-4 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" class="px-5 py-4 bg-gray-50 rounded-b-xl space-y-5 text-sm">

                        <!-- Jenis Properti -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Jenis properti proyek ini</label>
                            <div class="flex gap-6 flex-wrap">
                                @foreach ($jenisHunians as $jenis)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_hunian_id"
                                            id="jenis_{{ $jenis->id }}" value="{{ $jenis->id }}">
                                        <label class="form-check-label ml-1" for="jenis_{{ $jenis->id }}">
                                            {{ $jenis->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Provinsi & Kota -->
                        <div class="flex flex-col md:flex-row gap-4">
                            <!-- Provinsi -->
                            <div class="w-full">
                                <label class="block text-gray-700 font-medium mb-1">Provinsi</label>
                                <select x-model="selectedProvinsi"
                                    class="w-full border border-gray-300 rounded px-4 py-2" name="provinsi_id">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach ($provinsiList as $provinsi)
                                        <option value="{{ $provinsi->id }}">{{ $provinsi->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Kota -->
                            <div class="w-full">
                                <label class="block text-gray-700 font-medium mb-1">Kota</label>
                                <select class="w-full border border-gray-300 rounded px-4 py-2" name="kota_id">
                                    <option value="">Pilih Kota</option>
                                    <template x-for="kota in kotaList[selectedProvinsi] || []" :key="kota.id">
                                        <option :value="kota.id" x-text="kota.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <!-- Daftar Ruangan -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Ruangan yang akan didesain</label>
                            @foreach ($ruanganList as $r)
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm text-gray-800">{{ $r->ruangan }}</span>
                                    <div class="flex items-center gap-2">
                                        <button type="button"
                                            @click="if (counts[{{ $r->id }}] > 0) counts[{{ $r->id }}]--"
                                            class="bg-gray-200 px-3 py-1 rounded-full text-gray-600 hover:bg-gray-300">−</button>
                                        <span class="w-6 text-center" x-text="counts[{{ $r->id }}]"></span>
                                        <button type="button" @click="counts[{{ $r->id }}]++"
                                            class="bg-gray-200 px-3 py-1 rounded-full text-gray-600 hover:bg-gray-300">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Hidden Inputs for ruangan -->
                        <template x-for="[key, value] in Object.entries(counts)" :key="key">
                            <input type="hidden" :name="'ruangan_' + key" :value="value">
                        </template>

                    </div>
                </div>

                <!-- Tombol -->
                <div class="mt-6 text-right">
                    <button type="submit"
                        class="bg-[#697A5A] text-white px-6 py-2 rounded-lg hover:bg-[#556e4a] transition duration-300">
                        Konsultasi
                    </button>
                </div>

            </form>
        </div>
    </div>
    <script>
        function formRumahImpian() {
            return {
                selectedProvinsi: '',
                kotaList: @json($kotaList->groupBy('provinsi_id')->map(fn($group) => $group->map(fn($k) => ['id' => $k->id, 'name' => $k->nama_kota]))),
                counts: @json($ruanganList->pluck('id')->mapWithKeys(fn($id) => [$id => 0])),

                submitForm() {
                    const data = new FormData();
                    data.append('customer_id', '{{ $customer->id }}');
                    data.append('jenis_hunian_id', document.querySelector('[name="jenis_hunian_id"]:checked')?.value || '');
                    data.append('provinsi_id', this.selectedProvinsi);
                    data.append('kota_id', document.querySelector('[name="kota_id"]').value);

                    for (const [key, value] of Object.entries(this.counts)) {
                        data.append(`ruangan_${key}`, value);
                    }

                    fetch("{{ route('project.submit') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: data
                        })
                        .then(response => response.json())
                        .then(result => {
                            if (result.success && result.whatsapp_url) {
                                window.open(result.whatsapp_url, '_blank'); // buka WhatsApp di tab baru
                                window.location.href = '/homepage'; // redirect ke homepage
                            } else {
                                alert("Gagal mengirim data.");
                            }
                        })
                        .catch(error => {
                            console.error(error);
                            alert("Terjadi kesalahan.");
                        });
                }

            }
        }
    </script>

</body>

</html>
