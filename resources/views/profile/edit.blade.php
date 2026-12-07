<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">AKUN ANDA</p>
            <h1>Profil</h1>
            <p>Kelola informasi akun dan keamanan akses dashboard.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <section class="card h-100">
                <div class="card-body p-lg-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>
        </div>
        <div class="col-xl-5">
            <section class="card h-100">
                <div class="card-body p-lg-4">
                    @include('profile.partials.update-password-form')
                </div>
            </section>
        </div>
        <div class="col-12">
            <section class="card border-danger-subtle">
                <div class="card-body p-lg-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
