@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }} role="status">
        <x-icon name="check" />
        <span>{{ ['passwords.sent' => 'Tautan pemulihan telah dikirim ke email Anda.', 'passwords.reset' => 'Kata sandi berhasil diperbarui.', 'verification-link-sent' => 'Tautan verifikasi telah dikirim.'][$status] ?? $status }}</span>
    </div>
@endif
