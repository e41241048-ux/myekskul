{{-- Partial KTA hidden untuk eksport via html2canvas --}}
<div id="kta-hidden-export" aria-hidden="true" style="position:fixed; left:-10000px; top:-10000px; width:280px; height:450px; overflow:hidden; z-index:9999">
    <div class="kta-id-card" style="width:280px; height:450px; background:#fff; border-radius:4px; box-shadow:0 10px 20px rgba(0,0,0,.15); position:relative; overflow:hidden; font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
            /* Scoped KTA styles (prefixed to avoid collisions) */
            .kta-bg-top{position:absolute; top:0; left:0; width:100%; height:180px; z-index:1}
            .kta-bg-bottom{position:absolute; bottom:0; left:0; width:100%; height:160px; z-index:1}
            .kta-logo-area{position:absolute; top:8px; left:20px; z-index:2; display:flex; flex-direction:column; align-items:center; color:#fff}
            .kta-logo-area img{width:30px; height:auto; margin-bottom:2px}
            .kta-logo-area span{font-size:8px; font-weight:700; letter-spacing:.5px}
            .kta-content{position:relative; z-index:2; width:100%; display:flex; flex-direction:column; align-items:center; margin-top:100px}
            .kta-photo{width:90px; height:120px; background:#f0f8ff; border-radius:8px; border:2px solid #1b2a49; padding:3px; box-shadow:0 4px 6px rgba(0,0,0,.1); overflow:hidden; display:flex; justify-content:center; align-items:center}
            .kta-photo img{width:100%; height:100%; object-fit:cover; border-radius:4px}
            .kta-name{margin-top:15px; font-size:18px; font-weight:800; color:#111827; text-transform:uppercase; letter-spacing:.5px}
            .kta-subtitle{font-size:13px; font-weight:600; color:#2563eb; text-transform:uppercase; letter-spacing:1px; margin-top:2px; margin-bottom:20px}
            .kta-info-grid{display:grid; grid-template-columns:55px 10px 1fr; gap:6px 0; width:75%; font-size:10px; font-weight:700; color:#111827}
            .kta-info-grid span:nth-child(3n){font-weight:600; color:#374151}
            .kta-qr{position:absolute; bottom:20px; right:20px; z-index:2; width:60px; height:60px; background:#fff; padding:4px; border-radius:4px; box-shadow:0 2px 5px rgba(0,0,0,.2)}
            .kta-qr img{width:100%; height:100%}
        </style>

        <div class="kta-bg-top" aria-hidden="true">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%; height:100%">
                <path d="M0,0 L100,0 L100,45 C70,60 30,65 0,75 Z" fill="#cfd9e5"/>
                <path d="M0,0 L100,0 L100,25 C70,40 30,50 0,60 Z" fill="#009fe3"/>
                <path d="M0,0 L100,0 L100,5 C70,25 30,35 0,45 Z" fill="#1b2a49"/>
            </svg>
        </div>

        <div class="kta-bg-bottom" aria-hidden="true">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%; height:100%">
                <path d="M0,100 L100,100 L100,10 C70,50 30,80 0,90 Z" fill="#cfd9e5"/>
                <path d="M0,100 L100,100 L100,30 C70,60 30,90 0,95 Z" fill="#009fe3"/>
                <path d="M0,100 L100,100 L100,55 C70,80 30,95 0,100 Z" fill="#1b2a49"/>
            </svg>
        </div>

        <div class="kta-logo-area">
            <img src="{{ asset('images/logo/icon-myekskul.png') }}" alt="Logo">
            <span>MyEkskul</span>
        </div>

        <div class="kta-content">
            <div class="kta-photo">
                <img src="{{ $profileAvatarDataUri ?? ($profileAvatarUrl ?? asset('images/user/user.png')) }}" alt="Foto Profil">
            </div>

            <div class="kta-name">{{ $profileFullName ?? ($anggota?->nama_lengkap ?? 'Anggota') }}</div>
            <div class="kta-subtitle">{{ $profileRoleLabel ?? 'Anggota' }}</div>

            <div class="kta-info-grid">
                <span>NTA</span><span>:</span><span>{{ $anggota?->nta ?? '-' }}</span>
                <span>Kelas</span><span>:</span><span>{{ $profileClassLabel ?? ($anggota?->kelas ?? '-') }}</span>
                <span>Ekstra</span><span>:</span><span>{{ $organisasi?->nama ?? '-' }}</span>
            </div>
        </div>

        <div class="kta-qr">
            <img id="kta-qr-code" src="{{ $profileQrDataUri ?? '' }}" alt="QR Code">
        </div>
    </div>
</div>