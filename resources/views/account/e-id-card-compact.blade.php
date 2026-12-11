@extends('home')

@section('title')
<title>E ID-Card | FBWS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&display=swap" rel="stylesheet">
@endsection

@section('content')
@php
    $fallbackPhoto = asset('assets/img/avatars/5.png');
    $photo = $cardUser->profile_photo ? asset($cardUser->profile_photo) : $fallbackPhoto;
    $logo = asset('assets/logo3.png');
    $memberId = 'FBWS-' . str_pad((string) ($cardUser->id ?? 0), 4, '0', STR_PAD_LEFT);
    $joinedAt = $cardUser->created_at
        ? \Illuminate\Support\Carbon::parse($cardUser->created_at)->timezone(config('app.timezone'))
        : null;
    $validUpto = ($joinedAt ? $joinedAt->copy() : now(config('app.timezone')))->addYearsNoOverflow(2)->format('M Y');
    $joinedOn = $joinedAt ? $joinedAt->format('d M Y') : 'NA';
    $backUrl = $isAdminView ? route('user-management') : route('profile');
    $roleLabel = $cardUser->position ?: ucfirst((string) ($cardUser->role ?? 'Member'));
    $actualRole = ucfirst((string) ($cardUser->role ?? 'Member'));
    $positionLabel = $cardUser->position ?: 'Member';
    $phoneNumber = $cardUser->phone_number ?: 'Not Provided';
    $verificationUrl = route('account.membership-card.verify', \Illuminate\Support\Facades\Crypt::encryptString((string) $cardUser->id));
    $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=0&data=' . urlencode($verificationUrl);
    $downloadPayload = [
        'name' => $cardUser->name ?? 'NA',
        'role' => $actualRole,
        'position' => $positionLabel,
        'memberId' => $memberId,
        'userId' => (string) ($cardUser->id ?? 'NA'),
        'idCard' => $cardUser->id_card ?? 'Not Assigned',
        'phone' => $phoneNumber,
        'joinedOn' => $joinedOn,
        'address' => $cardUser->address ?? 'Address not provided',
        'validUpto' => $validUpto,
        'email' => 'farookabrotherswelfearsociety@gmail.com',
        'photo' => $photo,
        'logo' => $logo,
        'qr' => $qrImageUrl,
    ];
@endphp

<style>
    .eid-page { max-width: 1320px; margin: 0 auto; }
    .eid-hero {
        border-radius: 22px; padding: 22px 24px; margin-bottom: 18px;
        background: linear-gradient(135deg, #fff 0%, #fff7f1 45%, #edf5ff 100%);
        border: 1px solid rgba(247,114,30,.14); box-shadow: 0 14px 32px rgba(15,23,42,.07);
    }
    .eid-hero-top { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; }
    .eid-hero h1 { margin:0; font-size:2rem; font-weight:900; color:#122033; letter-spacing:-.03em; }
    .eid-hero p, .eid-note { margin:8px 0 0; color:#607287; font-size:14px; }
    .eid-note { font-size:12px; }
    .eid-toolbar { display:flex; flex-wrap:wrap; gap:10px; }
    .eid-toolbar a, .eid-toolbar button {
        border:0; border-radius:999px; padding:10px 16px; font-size:14px; font-weight:800;
        text-decoration:none; cursor:pointer; transition:transform .2s ease, box-shadow .2s ease;
    }
    .eid-toolbar a:hover, .eid-toolbar button:hover { transform:translateY(-2px); }
    .eid-btn-back { color:#122033; background:#fff; box-shadow:0 8px 20px rgba(15,23,42,.08); }
    .eid-btn-download { color:#fff; background:linear-gradient(135deg,#2b5c88,#173656); box-shadow:0 12px 24px rgba(23,54,86,.2); }
    .eid-btn-print { color:#fff; background:linear-gradient(135deg,#7f1010,#5d0d0d); box-shadow:0 12px 24px rgba(127,16,16,.18); }
    .eid-stage {
        border-radius:24px; padding:28px; background:linear-gradient(180deg,rgba(248,250,252,.98),rgba(255,255,255,.98));
        border:1px solid #e6edf5; box-shadow:0 18px 40px rgba(15,23,42,.06);
    }
    .eid-grid { display:grid; grid-template-columns:repeat(2,minmax(360px,440px)); gap:24px; justify-content:center; }
    .eid-card {
        width:100%; aspect-ratio:85.6 / 54; min-height:0; background:#fff; border:1px solid #d9e3ee; border-radius:18px;
        overflow:hidden; box-shadow:0 18px 38px rgba(15,23,42,.14); position:relative; isolation:isolate;
    }
    .eid-card::before { content:""; position:absolute; inset:8px; z-index:-1; border:1px solid rgba(18,32,51,.1); border-radius:12px; pointer-events:none; }
    .eid-front-head { position:absolute; inset:0 0 auto; height:25%; display:flex; justify-content:space-between; gap:10px; padding:12px 16px; align-items:center; background:linear-gradient(110deg,#fff 0%,#f4f8fc 72%,#e9f1f8 100%); border-bottom:1px solid #e4ebf2; }
    .eid-brand { display:flex; gap:10px; align-items:center; }
    .eid-brand img { width:42px; height:42px; object-fit:contain; border-radius:10px; border:1px solid rgba(18,32,51,.1); background:#fff; padding:3px; }
    .eid-brand-title { font-size:12px; line-height:1.35; font-weight:900; text-transform:uppercase; color:#122033; }
    .eid-brand-sub { display:block; margin-top:3px; font-size:8px; letter-spacing:.1em; color:#607287; }
    .eid-chip { padding:6px 9px; border-radius:999px; background:#f9eee6; color:#7f1010; font-size:9px; font-weight:900; letter-spacing:.1em; }
    .eid-photo { position:absolute; left:18px; top:31%; width:25%; height:57%; margin:0; padding:4px; border-radius:13px; border:1px solid rgba(18,32,51,.12); background:linear-gradient(180deg,#e6f7ff 0%,#fff 100%); box-shadow:0 5px 14px rgba(15,23,42,.1); }
    .eid-photo img { width:100%; height:100%; object-fit:cover; border-radius:10px; }
    .eid-front-body { position:absolute; left:31%; right:16px; top:30%; bottom:12%; padding:0; text-align:left; }
    .eid-name { margin:0; font-size:clamp(15px,2vw,21px); line-height:1.15; font-weight:900; color:#101827; }
    .eid-role { margin:4px 0 0; color:#334a65; font-size:12px; font-weight:800; }
    .eid-member-id { display:inline-block; margin:7px 0; padding:4px 9px; border-radius:6px; background:#7f1010; color:#fff; font-size:11px; font-weight:900; letter-spacing:.04em; }
    .eid-mini-grid, .eid-back-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:5px; }
    .eid-mini-grid { width:calc(100% - 48px); margin-top:-5px; }
    .eid-back-grid { margin-top:28px; }
    .eid-box { min-width:0; text-align:left; padding:8px 10px; border-radius:9px; background:#f8fbff; border:1px solid #e4edf7; }
    .eid-box span { display:block; margin-bottom:2px; font-size:7px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#607287; }
    .eid-box strong { display:block; font-size:10px; color:#122033; line-height:1.25; word-break:break-word; }
    .eid-qr-wrap {
        position:absolute; right:0; bottom:0; width:42px; text-align:center;
    }
    .eid-qr-wrap img {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        border: 1px solid #dbe5f0;
        background: #fff;
        padding: 2px;
    }
    .eid-qr-wrap span {
        display: block;
        margin-top: 2px;
        font-size: 6px;
        font-weight: 800;
        letter-spacing: .12em;
        color: #607287;
        text-transform: uppercase;
    }
    .eid-front-footer { position:absolute; left:0; right:0; bottom:0; padding:6px 14px; text-align:center; color:#fff; background:linear-gradient(100deg,#7f1010,#5d0d0d); font-size:9px; font-weight:900; letter-spacing:.1em; text-transform:uppercase; }
    .eid-back { background:linear-gradient(130deg,#f7f9fc 0%,#fff 62%,#f3f7fb 100%); }
    .eid-back-body { height:100%; padding:16px; display:flex; flex-direction:column; }
    .eid-back-logo { position:absolute; top:12px; right:16px; margin:0; }
    .eid-back-logo img { width:35px; height:35px; object-fit:contain; }
    .eid-policy {
        width:78%; padding:8px 10px; border-radius:10px; border:1px solid rgba(127,16,16,.08); background:rgba(127,16,16,.04);
        text-align:left; font-size:9px; font-weight:700; line-height:1.4; color:#2f4258;
    }
    .eid-valid { position:absolute; left:16px; right:16px; bottom:21%; display:flex; align-items:center; justify-content:space-between; text-align:left; }
    .eid-valid strong { display:block; font-size:10px; color:#7f1010; }
    .eid-sign { position:static; flex:0 0 72px; padding:4px; border-radius:8px; border:1px solid rgba(18,32,51,.16); background:#fff; text-align:center; }
    .eid-sign-mark { font-family:"Brush Script MT",cursive; font-size:17px; line-height:1; color:#718ba4; }
    .eid-sign small { display:block; margin-top:1px; font-size:7px; font-weight:800; }
    .eid-return { position:absolute; left:16px; right:16px; bottom:12px; margin:0; padding:0; }
    .eid-return small { display:block; margin-bottom:4px; font-size:7px; color:#607287; font-weight:700; }
    .eid-office { padding:6px 8px; border-radius:7px; background:#111; color:#fff; text-align:center; }
    .eid-office strong { display:block; font-size:9px; line-height:1.25; margin-bottom:2px; }
    .eid-office p { margin:0; font-size:7px; line-height:1.25; color:rgba(255,255,255,.82); }
    .eid-urdu {
        font-family: "Noto Nastaliq Urdu", "Segoe UI", serif;
        direction: rtl;
    }
    @media (max-width: 991px) { .eid-grid { grid-template-columns:minmax(0,560px); } }
    @media print {
        html, body { width:100%; height:100%; -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
        body * {
            visibility: hidden !important;
        }
        .eid-stage, .eid-stage * {
            visibility: visible !important;
        }
        .layout-navbar, .layout-menu, .footer, .eid-hero { display:none !important; }
        .content-wrapper, .content-wrapper>.container-xxl, .eid-page, .eid-stage {
            padding:0 !important; margin:0 !important; max-width:none !important; box-shadow:none !important; border:0 !important; background:#fff !important;
        }
        .eid-stage {
            position: absolute !important;
            left: 50% !important;
            top: 50% !important;
            width: auto !important;
            transform: translate(-50%, -50%) !important;
        }
        .eid-grid {
            grid-template-columns: repeat(2, 85.6mm) !important;
            gap: 6mm !important;
            align-items: center !important;
        }
        .eid-card {
            width:85.6mm !important;
            height:54mm !important;
            min-height:54mm !important;
            aspect-ratio:auto !important;
            border-radius:3mm !important;
            box-shadow:none !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .eid-stage, .eid-grid { overflow:visible !important; }
        .eid-front-head { padding:2.5mm 3mm !important; }
        .eid-brand img { width:10mm !important; height:10mm !important; }
        .eid-brand-title { font-size:7pt !important; }
        .eid-brand-sub { font-size:5pt !important; }
        .eid-chip { font-size:5.5pt !important; padding:1.2mm 2mm !important; }
        .eid-photo { left:3mm !important; padding:1mm !important; border-radius:2mm !important; }
        .eid-front-body { right:3mm !important; }
        .eid-name { font-size:11pt !important; }
        .eid-role { font-size:7pt !important; }
        .eid-member-id { font-size:6.5pt !important; margin:1mm 0 !important; padding:1mm 2mm !important; }
        .eid-mini-grid, .eid-back-grid { gap:1mm !important; }
        .eid-mini-grid { margin-top:0 !important; }
        .eid-box { padding:1.2mm 1.5mm !important; border-radius:1.5mm !important; }
        .eid-box span { font-size:4.2pt !important; }
        .eid-box strong { font-size:5.8pt !important; }
        .eid-qr-wrap img { width:8mm !important; height:8mm !important; }
        .eid-qr-wrap span { font-size:4pt !important; }
        .eid-front-footer { padding:1.3mm !important; font-size:5.5pt !important; }
        .eid-back-body { padding:3mm !important; }
        .eid-back-grid { margin-top:3mm !important; }
        .eid-back-logo { top:2.5mm !important; right:3mm !important; }
        .eid-back-logo img { width:9mm !important; height:9mm !important; }
        .eid-policy { font-size:5.5pt !important; padding:2mm !important; }
        .eid-valid { left:3mm !important; right:3mm !important; bottom:15mm !important; }
        .eid-valid strong { font-size:6pt !important; }
        .eid-sign { flex-basis:18mm !important; }
        .eid-sign-mark { font-size:10pt !important; }
        .eid-sign small, .eid-return small, .eid-office p { font-size:4.5pt !important; }
        .eid-office { padding:1.5mm !important; }
        .eid-office strong { font-size:5.5pt !important; }
        .eid-return { left:3mm !important; right:3mm !important; bottom:2.5mm !important; }
        @page { size: A4 landscape; margin: 10mm; }
    }
</style>

<div class="eid-page">
    <div class="eid-hero">
        <div class="eid-hero-top">
            <div>
                <h1>E ID-Card</h1>
                <p>{{ $isAdminView ? 'Selected member card preview for admin.' : 'Your member card is now inside the portal layout.' }}</p>
                <div class="eid-note">Landscape ID-card preview · standard card size · print-ready front and back</div>
            </div>
            <div class="eid-toolbar">
                <a href="{{ $backUrl }}" class="eid-btn-back">Back</a>
                <button type="button" class="eid-btn-download" onclick="downloadCardSheet()">Download</button>
                <button type="button" class="eid-btn-print" onclick="window.print()">Print Card</button>
            </div>
        </div>
    </div>

    <div class="eid-stage" id="eidCardSheet">
        <div class="eid-grid">
            <section class="eid-card">
                <div class="eid-front-head">
                    <div class="eid-brand">
                        <img src="{{ $logo }}" alt="FBWS Logo">
                        <div class="eid-brand-title">
                            Farooka Brothers Welfare Society
                            <span class="eid-brand-sub">Official Member Identity</span>
                        </div>
                    </div>
                    <div class="eid-chip">Front Side</div>
                </div>
                <div class="eid-photo"><img src="{{ $photo }}" alt="{{ $cardUser->name }}"></div>
                <div class="eid-front-body">
                    <h2 class="eid-name eid-urdu">{{ $cardUser->name ?? 'NA' }}</h2>
                    <p class="eid-role">{{ $roleLabel }}</p>
                    <div class="eid-member-id">{{ $memberId }}</div>
                    <div class="eid-mini-grid">
                        <div class="eid-box"><span>Role</span><strong>{{ $actualRole }}</strong></div>
                        <div class="eid-box"><span>User ID Number</span><strong>{{ $cardUser->id ?? 'NA' }}</strong></div>
                        <div class="eid-box"><span>ID Card Number</span><strong>{{ $cardUser->id_card ?? 'Not Assigned' }}</strong></div>
                        <div class="eid-box"><span>Phone Number</span><strong>{{ $phoneNumber }}</strong></div>
                    </div>
                    <div class="eid-qr-wrap">
                        <img src="{{ $qrImageUrl }}" alt="Verification QR">
                        <span>Scan to Verify</span>
                    </div>
                </div>
                <div class="eid-front-footer">Member Card</div>
            </section>

            <section class="eid-card eid-back">
                <div class="eid-back-body">
                    <div class="eid-back-logo"><img src="{{ $logo }}" alt="FBWS Logo"></div>
                    <div class="eid-policy">
                        The member must keep this card for society record and verification.
                        Please produce this card whenever required.
                    </div>
                    <div class="eid-valid">
                        <strong>Valid Upto : {{ $validUpto }}</strong>
                        <div class="eid-sign">
                            <div class="eid-sign-mark">FBWS</div>
                            <small>Authorized</small>
                        </div>
                    </div>
                    <div class="eid-back-grid">
                        <div class="eid-box"><span>Position</span><strong>{{ $positionLabel }}</strong></div>
                        <div class="eid-box"><span>Joined On</span><strong>{{ $joinedOn }}</strong></div>
                        <div class="eid-box"><span>Phone Number</span><strong>{{ $phoneNumber }}</strong></div>
                        <div class="eid-box"><span>Address</span><strong class="eid-urdu">{{ $cardUser->address ?? 'Address not provided' }}</strong></div>
                    </div>
                    <div class="eid-return">
                        <small>Please return to the nearest FBWS office if found.</small>
                        <div class="eid-office">
                            <strong>Farooka Brothers Welfare Society</strong>
                            <p>Email: farookabrotherswelfearsociety@gmail.com<br>Reference: {{ $memberId }}</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    const eidCardData = @json($downloadPayload);

    function roundRect(ctx, x, y, width, height, radius, fillStyle, strokeStyle = null, lineWidth = 1) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.arcTo(x + width, y, x + width, y + height, radius);
        ctx.arcTo(x + width, y + height, x, y + height, radius);
        ctx.arcTo(x, y + height, x, y, radius);
        ctx.arcTo(x, y, x + width, y, radius);
        ctx.closePath();
        if (fillStyle) {
            ctx.fillStyle = fillStyle;
            ctx.fill();
        }
        if (strokeStyle) {
            ctx.lineWidth = lineWidth;
            ctx.strokeStyle = strokeStyle;
            ctx.stroke();
        }
    }

    function drawWrappedText(ctx, text, x, y, maxWidth, lineHeight, maxLines = 3) {
        const words = String(text || '').split(' ');
        let line = '';
        let lineCount = 0;

        for (let n = 0; n < words.length; n++) {
            const testLine = line + words[n] + ' ';
            if (ctx.measureText(testLine).width > maxWidth && n > 0) {
                ctx.fillText(line.trim(), x, y);
                line = words[n] + ' ';
                y += lineHeight;
                lineCount++;
                if (lineCount >= maxLines - 1) {
                    break;
                }
            } else {
                line = testLine;
            }
        }

        ctx.fillText(line.trim(), x, y);
    }

    function loadImage(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }

    function isUrduText(text) {
        return /[\u0600-\u06FF]/.test(String(text || ''));
    }

    function setCanvasFont(ctx, weight, size, text, align = 'start') {
        const family = isUrduText(text)
            ? '"Noto Nastaliq Urdu", "Segoe UI", serif'
            : '"Segoe UI", Arial, sans-serif';
        ctx.font = `${weight} ${size}px ${family}`;
        ctx.textAlign = align;
    }

    async function downloadCardSheet() {
        try {
            if (document.fonts && document.fonts.load) {
                await Promise.all([
                    document.fonts.load('700 24px "Noto Nastaliq Urdu"'),
                    document.fonts.load('900 32px "Noto Nastaliq Urdu"')
                ]);
            }

            const [photoImg, logoImg, qrImg] = await Promise.all([
                loadImage(eidCardData.photo),
                loadImage(eidCardData.logo),
                loadImage(eidCardData.qr),
            ]);

            const canvas = document.createElement('canvas');
            canvas.width = 1600;
            canvas.height = 900;
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            const drawCardBase = (x, y, w, h) => {
                roundRect(ctx, x, y, w, h, 26, '#ffffff', '#d9e3ee', 2);
                roundRect(ctx, x + 12, y + 12, w - 24, h - 24, 18, null, 'rgba(18,32,51,0.08)', 2);
            };

            const drawInfoBox = (x, y, w, label, value) => {
                roundRect(ctx, x, y, w, 62, 16, '#f8fbff', '#e4edf7', 2);
                ctx.fillStyle = '#607287';
                setCanvasFont(ctx, '700', 13, label);
                ctx.fillText(label.toUpperCase(), x + 14, y + 22);
                ctx.fillStyle = '#122033';
                setCanvasFont(ctx, '700', 18, value);
                drawWrappedText(ctx, value, x + 14, y + 47, w - 28, 18, 2);
            };

            const frontX = 170, frontY = 70, cardW = 540, cardH = 720;
            const backX = 760, backY = 70;

            drawCardBase(frontX, frontY, cardW, cardH);
            drawCardBase(backX, backY, cardW, cardH);

            ctx.drawImage(logoImg, frontX + 24, frontY + 22, 48, 48);
            ctx.fillStyle = '#122033';
            setCanvasFont(ctx, '900', 17, 'FAROOKA BROTHERS WELFARE');
            ctx.fillText('FAROOKA BROTHERS WELFARE', frontX + 86, frontY + 34);
            ctx.fillText('SOCIETY', frontX + 86, frontY + 58);
            ctx.fillStyle = '#607287';
            setCanvasFont(ctx, '700', 13, 'OFFICIAL MEMBER IDENTITY');
            ctx.fillText('OFFICIAL MEMBER IDENTITY', frontX + 86, frontY + 88);
            ctx.fillStyle = '#7f1010';
            setCanvasFont(ctx, '900', 14, 'Front Side');
            ctx.fillText('Front Side', frontX + 395, frontY + 52);

            roundRect(ctx, frontX + 180, frontY + 110, 180, 210, 20, '#ffffff', 'rgba(18,32,51,0.12)', 2);
            ctx.drawImage(photoImg, frontX + 190, frontY + 120, 160, 190);

            ctx.fillStyle = '#101827';
            setCanvasFont(ctx, '900', 34, eidCardData.name, 'center');
            drawWrappedText(ctx, eidCardData.name, frontX + cardW / 2, frontY + 370, 340, 38, 2);
            ctx.fillStyle = '#334a65';
            setCanvasFont(ctx, '800', 28, eidCardData.role, 'center');
            ctx.fillText(eidCardData.role, frontX + cardW / 2, frontY + 435);
            ctx.fillStyle = '#122033';
            setCanvasFont(ctx, '900', 22, eidCardData.memberId, 'center');
            ctx.fillText(eidCardData.memberId, frontX + cardW / 2, frontY + 495);
            ctx.textAlign = 'start';
            ctx.strokeStyle = 'rgba(127,16,16,0.35)';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(frontX + 80, frontY + 455);
            ctx.lineTo(frontX + cardW - 80, frontY + 455);
            ctx.stroke();

            drawInfoBox(frontX + 24, frontY + 520, cardW - 48, 'Role', eidCardData.role);
            drawInfoBox(frontX + 24, frontY + 592, 238, 'User ID Number', eidCardData.userId);
            drawInfoBox(frontX + 278, frontY + 592, 238, 'ID Card Number', eidCardData.idCard);
            roundRect(ctx, frontX + 206, frontY + 662, 128, 128, 16, '#ffffff', '#dbe5f0', 2);
            ctx.drawImage(qrImg, frontX + 220, frontY + 676, 100, 100);
            ctx.fillStyle = '#607287';
            setCanvasFont(ctx, '700', 12, 'Scan to Verify', 'center');
            ctx.fillText('Scan to Verify', frontX + 270, frontY + 807);

            roundRect(ctx, frontX, frontY + cardH - 58, cardW, 58, 0, '#7f1010');
            ctx.fillStyle = '#ffffff';
            ctx.font = '900 20px Segoe UI';
            ctx.textAlign = 'center';
            ctx.fillText('MEMBER CARD', frontX + cardW / 2, frontY + cardH - 22);
            ctx.textAlign = 'start';

            ctx.drawImage(logoImg, backX + 241, backY + 24, 58, 58);
            roundRect(ctx, backX + 28, backY + 110, cardW - 56, 120, 24, 'rgba(127,16,16,0.04)', 'rgba(127,16,16,0.08)', 2);
            ctx.fillStyle = '#2f4258';
            setCanvasFont(ctx, '700', 18, 'The member must keep this card for society record and verification.', 'center');
            drawWrappedText(ctx, 'The member must keep this card for society record and verification. Please produce this card whenever required.', backX + cardW / 2, backY + 155, cardW - 110, 34, 3);
            ctx.fillStyle = '#122033';
            setCanvasFont(ctx, '800', 18, `Valid Upto : ${eidCardData.validUpto}`, 'center');
            ctx.fillText(`Valid Upto : ${eidCardData.validUpto}`, backX + cardW / 2, backY + 275);
            ctx.textAlign = 'start';

            roundRect(ctx, backX + 200, backY + 305, 140, 86, 14, '#ffffff', 'rgba(18,32,51,0.16)', 2);
            ctx.fillStyle = '#93aec8';
            setCanvasFont(ctx, '900', 34, 'FBWS', 'center');
            ctx.fillText('FBWS', backX + 270, backY + 356);
            ctx.fillStyle = '#122033';
            setCanvasFont(ctx, '800', 16, 'Authorized', 'center');
            ctx.fillText('Authorized', backX + 270, backY + 382);
            ctx.textAlign = 'start';

            drawInfoBox(backX + 24, backY + 410, cardW - 48, 'Position', eidCardData.position);
            drawInfoBox(backX + 24, backY + 482, cardW - 48, 'Joined On', eidCardData.joinedOn);
            drawInfoBox(backX + 24, backY + 554, cardW - 48, 'Phone Number', eidCardData.phone);
            drawInfoBox(backX + 24, backY + 626, cardW - 48, 'Address', eidCardData.address);

            ctx.fillStyle = '#607287';
            setCanvasFont(ctx, '700', 14, 'Please return to the nearest FBWS office if found.');
            ctx.fillText('Please return to the nearest FBWS office if found.', backX + 24, backY + 710);
            roundRect(ctx, backX + 24, backY + 726, cardW - 48, 46, 0, '#111111');
            ctx.fillStyle = '#ffffff';
            setCanvasFont(ctx, '800', 15, 'Farooka Brothers Welfare Society', 'center');
            ctx.fillText('Farooka Brothers Welfare Society', backX + cardW / 2, backY + 755);
            ctx.textAlign = 'start';

            const link = document.createElement('a');
            link.href = canvas.toDataURL('image/png');
            link.download = 'fbws-e-id-card.png';
            document.body.appendChild(link);
            link.click();
            link.remove();
        } catch (error) {
            window.print();
        }
    }
</script>
@endsection
