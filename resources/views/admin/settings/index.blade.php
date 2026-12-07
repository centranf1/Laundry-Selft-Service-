<x-app-layout>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Pengaturan Sistem</h1>
        </div>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')
                    @forelse ($settings as $index => $setting)
                        <div class="mb-3">
                            <label class="form-label">{{ $setting->key }}</label>
                            <input type="hidden" name="settings[{{ $index }}][key]" value="{{ $setting->key }}">
                            <input class="form-control" name="settings[{{ $index }}][value]" value="{{ $setting->value }}">
                        </div>
                    @empty
                        <p class="text-secondary mb-3">Belum ada pengaturan.</p>
                    @endforelse
                    @if ($settings->isNotEmpty())
                        <button class="btn btn-primary rounded-pill px-4" type="submit">Simpan</button>
                    @endif
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
