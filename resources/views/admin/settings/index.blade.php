<x-app-layout>
    @php
        $settingLabels = [
            'business_name' => ['Nama bisnis', 'Nama yang ditampilkan sebagai identitas usaha.'],
            'timezone' => ['Zona waktu', 'Digunakan untuk tanggal dan waktu operasional.'],
            'currency' => ['Mata uang', 'Kode mata uang untuk nominal transaksi.'],
            'pricing_minimum_amount' => ['Nominal minimum', 'Nominal pembayaran terkecil yang diterima.'],
            'pricing_maximum_amount' => ['Nominal maksimum', 'Batas maksimum nominal. Isi 0 jika tidak dibatasi.'],
            'pricing_rounding_increment' => ['Kelipatan pembulatan', 'Tarif dibulatkan ke kelipatan nominal ini.'],
        ];
    @endphp

    <div class="page-header">
        <div>
            <p class="page-kicker">PREFERENSI BISNIS</p>
            <h1>Pengaturan sistem</h1>
            <p>Kelola identitas usaha dan parameter dasar operasional.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-body p-lg-4">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')
                @forelse ($settings as $index => $setting)
                    @php
                        [$label, $description] = $settingLabels[$setting->key] ?? [str($setting->key)->replace('_', ' ')->title(), 'Nilai konfigurasi sistem.'];
                        $isNumeric = str_starts_with($setting->key, 'pricing_');
                    @endphp
                    <div class="settings-field">
                        <div class="settings-copy">
                            <label class="form-label mb-1" for="setting-{{ $index }}">{{ $label }}</label>
                            <p class="small text-secondary mb-0">{{ $description }}</p>
                        </div>
                        <input type="{{ $isNumeric ? 'number' : 'text' }}" @if($isNumeric) min="0" step="1" @endif id="setting-{{ $index }}" class="form-control" name="settings[{{ $index }}][value]" value="{{ $setting->value }}" @if($setting->key === 'business_name') maxlength="100" @endif>
                        <input type="hidden" name="settings[{{ $index }}][key]" value="{{ $setting->key }}">
                    </div>
                @empty
                    <div class="empty-state"><x-icon name="settings" /><p>Pengaturan belum tersedia. Jalankan seeder pengaturan awal.</p></div>
                @endforelse
                @if ($settings->isNotEmpty())
                    <div class="d-flex justify-content-end mt-4"><button class="btn btn-primary px-4" type="submit">Simpan pengaturan</button></div>
                @endif
            </form>
        </div>
    </section>
</x-app-layout>
