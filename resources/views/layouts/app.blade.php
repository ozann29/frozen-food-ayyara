<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Frozen Food Ayyara') — Sistem Pemesanan &amp; POS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sky: #0284C7;
            --sky-hover: #0369A1;
            --sky-deep: #0C4A6E;
            --sky-soft: #E0F2FE;
            --ice-bg: #F0F9FF;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --border-strong: #CBD5E1;
            --orange: #FF7A00;
            --orange-hover: #E56B00;
            --orange-lip: #C25700;
            --orange-soft: #FFF4E8;
            --ink: #0F172A;
            --ink-2: #334155;
            --muted: #64748B;

            --green-bg: #DCFCE7;
            --green-tx: #166534;
            --yellow-bg: #FEF9C3;
            --yellow-tx: #854D0E;
            --red-bg: #FEE2E2;
            --red-tx: #991B1B;
            --blue-bg: #DBEAFE;
            --blue-tx: #1E40AF;
            --amber-bg: #FFEDD5;
            --amber-tx: #9A3412;

            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 18px;
            --shadow-card: 0 1px 2px rgba(12, 74, 110, 0.05), 0 10px 26px -16px rgba(2, 132, 199, 0.18);
            --shadow-lift: 0 4px 10px rgba(12, 74, 110, 0.06), 0 18px 34px -18px rgba(2, 132, 199, 0.25);
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background-color: var(--ice-bg);
            background-image:
                radial-gradient(circle at 12% 8%, rgba(186, 230, 253, 0.55) 0%, transparent 42%),
                radial-gradient(circle at 88% 0%, rgba(224, 242, 254, 0.9) 0%, transparent 38%),
                radial-gradient(rgba(2, 132, 199, 0.055) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .tabular-nums, .rp {
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.01em;
        }

        h1, h2, h3, h4, h5, h6 {
            letter-spacing: -0.025em;
            color: var(--ink);
        }

        /* ========== BRAND MARK ========== */
        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ink);
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(145deg, #0EA5E9 0%, #0284C7 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 3px 0 #0369A1, 0 8px 18px -6px rgba(2, 132, 199, 0.5);
            flex-shrink: 0;
        }
        .brand-title {
            font-weight: 800;
            font-size: 1.05rem;
            line-height: 1.08;
            color: var(--ink);
        }
        .brand-sub {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--sky);
        }

        /* ========== STICKY TOP PILL NAVBAR ========== */
        .topbar-ayyara {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(203, 213, 225, 0.72);
            box-shadow: 0 4px 20px -14px rgba(12, 74, 110, 0.16);
        }
        .nav-pill-track {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background: #EFF6FF;
            border: 1px solid #DBEAFE;
            overflow-x: auto;
            max-width: 100%;
            scrollbar-width: none;
        }
        .nav-pill-track::-webkit-scrollbar { display: none; }
        .nav-pill-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 0.855rem;
            font-weight: 600;
            color: var(--ink-2);
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
            border: none;
            background: transparent;
        }
        .nav-pill-link:hover {
            color: var(--sky-hover);
            background: rgba(255, 255, 255, 0.72);
        }
        .nav-pill-link.active {
            background: var(--sky);
            color: #FFFFFF;
            box-shadow: 0 2px 0 var(--sky-hover), 0 6px 14px -6px rgba(2, 132, 199, 0.5);
        }
        .nav-pill-badge {
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            background: var(--orange);
            color: #FFFFFF;
            line-height: 1.2;
        }
        .nav-pill-link.active .nav-pill-badge {
            background: #FFFFFF;
            color: var(--orange-lip);
        }

        /* User chip */
        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 4px 12px 4px 4px;
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 999px;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
            color: var(--sky-deep);
            font-weight: 800;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* ========== SURFACES & CARDS ========== */
        .card-ayyara {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }
        .card-ayyara-sm {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
        }

        /* ========== TACTILE BUTTONS ========== */
        .btn-sky {
            background: linear-gradient(180deg, #0EA5E9 0%, #0284C7 100%);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.88rem;
            border: none;
            border-radius: 11px;
            padding: 0.56rem 1.05rem;
            box-shadow: 0 2px 0 var(--sky-hover), 0 8px 18px -8px rgba(2, 132, 199, 0.58);
            transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.15s ease;
        }
        .btn-sky:hover {
            color: #FFFFFF;
            filter: brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 3px 0 var(--sky-hover), 0 12px 22px -8px rgba(2, 132, 199, 0.62);
        }
        .btn-sky:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 var(--sky-hover), 0 4px 10px -6px rgba(2, 132, 199, 0.45);
        }
        .btn-sky:disabled {
            opacity: 0.55;
            transform: none;
            box-shadow: none;
        }

        .btn-orange {
            background: linear-gradient(180deg, #FF8E24 0%, #FF7A00 100%);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.88rem;
            border: none;
            border-radius: 11px;
            padding: 0.56rem 1.1rem;
            box-shadow: 0 2px 0 var(--orange-lip), 0 8px 18px -8px rgba(255, 122, 0, 0.6);
            transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.15s ease;
        }
        .btn-orange:hover {
            color: #FFFFFF;
            filter: brightness(1.03);
            transform: translateY(-1px);
            box-shadow: 0 3px 0 var(--orange-lip), 0 12px 22px -8px rgba(255, 122, 0, 0.64);
        }
        .btn-orange:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 var(--orange-lip);
        }
        .btn-orange:disabled {
            opacity: 0.55;
            transform: none;
            box-shadow: none;
        }

        .btn-ice {
            background: #F0F9FF;
            color: var(--sky-hover);
            border: 1px solid #BAE6FD;
            font-weight: 600;
            font-size: 0.86rem;
            border-radius: 11px;
            padding: 0.52rem 0.95rem;
            transition: all 0.15s ease;
        }
        .btn-ice:hover {
            background: #E0F2FE;
            color: var(--sky-deep);
            border-color: #7DD3FC;
        }

        .btn-soft-danger {
            background: var(--red-bg);
            color: var(--red-tx);
            border: 1px solid #FECACA;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 10px;
            padding: 0.45rem 0.9rem;
            transition: all 0.15s ease;
        }
        .btn-soft-danger:hover {
            background: #FCA5A5;
            color: #7F1D1D;
        }

        .btn-soft-muted {
            background: #FFFFFF;
            color: var(--ink-2);
            border: 1px solid var(--border-strong);
            font-weight: 600;
            font-size: 0.86rem;
            border-radius: 11px;
            padding: 0.5rem 0.95rem;
            transition: all 0.15s ease;
        }
        .btn-soft-muted:hover {
            background: #F1F5F9;
            color: var(--ink);
        }

        /* ========== SOFT PILL BADGES ========== */
        .pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            line-height: 1.25;
            white-space: nowrap;
        }
        .pill-success { background: var(--green-bg); color: var(--green-tx); }
        .pill-warning { background: var(--yellow-bg); color: var(--yellow-tx); }
        .pill-danger  { background: var(--red-bg); color: var(--red-tx); }
        .pill-app     { background: var(--blue-bg); color: var(--blue-tx); }
        .pill-pos     { background: var(--amber-bg); color: var(--amber-tx); }
        .pill-neutral { background: #F1F5F9; color: #475569; }

        /* ========== FORMS ========== */
        .form-label-ayyara {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--ink-2);
            margin-bottom: 0.35rem;
        }
        .form-control-ayyara, .form-select-ayyara {
            border-radius: 11px;
            border: 1px solid var(--border-strong);
            padding: 0.58rem 0.88rem;
            font-size: 0.9rem;
            color: var(--ink);
            background-color: #FFFFFF;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control-ayyara:focus, .form-select-ayyara:focus {
            border-color: var(--sky);
            box-shadow: 0 0 0 3.5px rgba(2, 132, 199, 0.16);
            outline: none;
        }

        /* ========== TABLES ========== */
        .table-ayyara {
            margin-bottom: 0;
            font-size: 0.875rem;
        }
        .table-ayyara thead th {
            background: #F8FAFC;
            color: var(--muted);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.055em;
            border-bottom: 1px solid var(--border);
            padding: 0.78rem 0.95rem;
            white-space: nowrap;
        }
        .table-ayyara tbody td {
            padding: 0.82rem 0.95rem;
            vertical-align: middle;
            border-bottom: 1px solid #F1F5F9;
            color: var(--ink-2);
        }
        .table-ayyara tbody tr:last-child td {
            border-bottom: none;
        }
        .table-ayyara tbody tr:hover td {
            background: #F8FBFF;
        }

        /* ========== FILTER PILLS ========== */
        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.42rem 0.95rem;
            border-radius: 999px;
            font-size: 0.83rem;
            font-weight: 600;
            background: #FFFFFF;
            color: var(--ink-2);
            border: 1px solid var(--border);
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .filter-pill:hover {
            border-color: #7DD3FC;
            color: var(--sky-hover);
            background: #F0F9FF;
        }
        .filter-pill.active {
            background: var(--sky);
            color: #FFFFFF;
            border-color: var(--sky);
            box-shadow: 0 2px 0 var(--sky-hover), 0 6px 12px -6px rgba(2, 132, 199, 0.5);
        }

        /* ========== STEPPER ========== */
        .stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: #F8FAFC;
            overflow: hidden;
            height: 34px;
        }
        .stepper button {
            width: 30px;
            height: 100%;
            border: none;
            background: transparent;
            color: var(--ink-2);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.12s ease;
        }
        .stepper button:hover {
            background: var(--sky-soft);
            color: var(--sky-deep);
        }
        .stepper input {
            width: 34px;
            border: none;
            background: transparent;
            text-align: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
            padding: 0;
        }
        .stepper input:focus { outline: none; }

        /* ========== STOCK BAR ========== */
        .stock-bar {
            height: 6px;
            border-radius: 999px;
            background: #E2E8F0;
            overflow: hidden;
        }
        .stock-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.25s ease;
        }

        /* ========== TOAST CONTAINER ========== */
        .toast-ayyara-stack {
            position: fixed;
            top: 76px;
            right: 18px;
            z-index: 1090;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: min(360px, calc(100vw - 32px));
        }
        .toast-ayyara {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-left: 4px solid var(--sky);
            border-radius: 13px;
            padding: 12px 15px;
            box-shadow: 0 12px 30px -12px rgba(15, 23, 42, 0.24);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.86rem;
            font-weight: 600;
            animation: slideToast 0.22s ease;
        }
        .toast-ayyara.success { border-left-color: #16A34A; }
        .toast-ayyara.danger  { border-left-color: #DC2626; }
        .toast-ayyara.warning { border-left-color: var(--orange); }
        @keyframes slideToast {
            from { opacity: 0; transform: translateY(-8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ========== MOBILE BOTTOM NAV (PELANGGAN) ========== */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            border-top: 1px solid var(--border);
            padding: 6px 8px calc(8px + env(safe-area-inset-bottom));
            box-shadow: 0 -8px 26px -14px rgba(12, 74, 110, 0.18);
        }
        .mobile-bottom-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            font-size: 0.69rem;
            font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            border: none;
            background: transparent;
            padding: 4px 6px;
            border-radius: 12px;
            position: relative;
            width: 100%;
        }
        .mobile-bottom-item i {
            font-size: 1.22rem;
            line-height: 1.1;
        }
        .mobile-bottom-item.active {
            color: var(--sky);
            background: #EFF6FF;
        }

        /* ========== RESPONSIVE PADDING ========== */
        @media (max-width: 767.98px) {
            body.has-bottom-nav {
                padding-bottom: 84px;
            }
            .toast-ayyara-stack {
                top: auto;
                bottom: 82px;
                right: 12px;
                left: 12px;
                max-width: none;
            }
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; background-image: none !important; }
            .card-ayyara, .card-ayyara-sm { box-shadow: none !important; border-color: #CBD5E1 !important; }
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body-class')">
    @yield('topbar')

    {{-- Toast stack --}}
    <div id="ayyaraToastStack" class="toast-ayyara-stack no-print">
        @if(session('success'))
            <div class="toast-ayyara success" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()" aria-label="Tutup"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="toast-ayyara danger" role="alert">
                <i class="bi bi-exclamation-octagon-fill text-danger fs-5"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()" aria-label="Tutup"></button>
            </div>
        @endif
        @if($errors->any() && !View::hasSection('inline-errors'))
            <div class="toast-ayyara danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div class="flex-grow-1">
                    <div class="fw-bold mb-1">Periksa kembali input Anda:</div>
                    <ul class="mb-0 ps-3 small fw-normal">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()" aria-label="Tutup"></button>
            </div>
        @endif
    </div>

    <main>
        @yield('content')
    </main>

    {{-- Modal Konfirmasi Universal (pengganti confirm() bawaan browser) --}}
    <div class="modal fade" id="ayyaraConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                         id="ayyaraConfirmIconWrap"
                         style="width: 54px; height: 54px; background: #FEE2E2; color: #991B1B;">
                        <i class="bi bi-exclamation-triangle-fill fs-4" id="ayyaraConfirmIcon"></i>
                    </div>
                    <h6 class="fw-bold mb-1" id="ayyaraConfirmTitle">Konfirmasi</h6>
                    <p class="small text-secondary mb-4" id="ayyaraConfirmMessage">Apakah Anda yakin?</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-soft-muted flex-fill" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger flex-fill fw-bold rounded-3" id="ayyaraConfirmOkBtn">Ya, Lanjutkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @yield('bottom-nav')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.formatRp = function (amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        };

        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        window.ayyaraToast = function (message, type = 'success') {
            const stack = document.getElementById('ayyaraToastStack');
            if (!stack) return;
            const iconMap = {
                success: 'bi-check-circle-fill text-success',
                danger: 'bi-exclamation-octagon-fill text-danger',
                warning: 'bi-info-circle-fill text-warning',
                info: 'bi-info-circle-fill text-primary'
            };
            const el = document.createElement('div');
            el.className = `toast-ayyara ${type}`;
            el.innerHTML = `<i class="bi ${iconMap[type] || iconMap.info} fs-5"></i><div class="flex-grow-1"></div><button type="button" class="btn-close btn-sm" aria-label="Tutup"></button>`;
            el.querySelector('.flex-grow-1').textContent = message;
            el.querySelector('.btn-close').addEventListener('click', () => el.remove());
            stack.appendChild(el);
            setTimeout(() => {
                el.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(() => el.remove(), 260);
            }, 3600);
        };

        // Auto-hide flash toasts
        setTimeout(() => {
            document.querySelectorAll('#ayyaraToastStack .toast-ayyara').forEach((t, i) => {
                setTimeout(() => {
                    t.style.transition = 'opacity 0.3s ease';
                    t.style.opacity = '0';
                    setTimeout(() => t.remove(), 310);
                }, 4200 + i * 250);
            });
        }, 300);

        // Modal konfirmasi untuk form [data-confirm]
        let pendingConfirmForm = null;
        const confirmModalEl = document.getElementById('ayyaraConfirmModal');
        const confirmModal = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form.dataset.confirmed === 'true') return;
            if (form.hasAttribute('data-confirm')) {
                e.preventDefault();
                pendingConfirmForm = form;
                document.getElementById('ayyaraConfirmTitle').textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
                document.getElementById('ayyaraConfirmMessage').textContent = form.dataset.confirm;
                const okBtn = document.getElementById('ayyaraConfirmOkBtn');
                okBtn.textContent = form.dataset.confirmOk || 'Ya, Lanjutkan';
                confirmModal.show();
            }
        });

        document.getElementById('ayyaraConfirmOkBtn')?.addEventListener('click', function () {
            if (pendingConfirmForm) {
                pendingConfirmForm.dataset.confirmed = 'true';
                confirmModal.hide();
                pendingConfirmForm.submit();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
