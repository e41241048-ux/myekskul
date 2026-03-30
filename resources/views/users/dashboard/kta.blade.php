<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>KTA - {{ $profileFullName ?? 'Anggota' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; }
        .kta { width:350px; height:220px; border:2px solid #0f172a; border-radius:8px; padding:12px; display:flex; gap:12px }
        .left { width:110px; display:flex; flex-direction:column; align-items:center; justify-content:center }
        .photo { width:88px; height:112px; background:#f3f4f6; border:1px solid #d1d5db; }
        .right { flex:1; display:flex; flex-direction:column; justify-content:space-between }
        .org { font-size:12px; color:#374151; font-weight:700 }
        .title { font-size:16px; font-weight:800; margin-top:4px }
        .meta { font-size:12px; color:#111827 }
        .small { font-size:11px; color:#6b7280 }
        .footer { display:flex; justify-content:space-between; align-items:center; margin-top:6px }
        .signature { text-align:center; font-size:11px }
    </style>
</head>
<body>
    <div class="kta">
        <div class="left">
            <div class="photo">
                @if(!empty($profileAvatarUrl))
                    <img src="{{ $profileAvatarUrl }}" alt="avatar" style="width:88px;height:112px;object-fit:cover" />
                @endif
            </div>
        </div>
        <div class="right">
            <div>
                <div class="org">{{ config('app.name', 'Organisasi') }}</div>
                <div class="title">Kartu Tanda Anggota</div>
                <div style="height:8px"></div>
                <div class="meta">
                    <strong>{{ $profileFullName ?? '-' }}</strong><br />
                    NTA: {{ $anggota?->nta ?: '-' }}<br />
                    Kelas: {{ $anggota?->kelas ?: '-' }}
                </div>
            </div>

            <div class="footer">
                <div class="small signature">
                    <div>Ketua</div>
                    <div style="height:36px"></div>
                    <div>________________</div>
                </div>

                <div>
                    {{-- QR code (uses Google Chart API as fallback) --}}
                    @php
                        $qrData = urlencode(($profileFullName ?? '-') . ' | NTA: ' . ($anggota?->nta ?: '-'));
                    @endphp
                    <img src="https://chart.googleapis.com/chart?cht=qr&chs=130x130&chl={{ $qrData }}" alt="QR" style="width:80px;height:80px" />
                </div>
            </div>
        </div>
    </div>
</body>
</html>
