<!-- Page Transition Overlay (Hanya muncul saat berpindah ke halaman berbeda) -->
<style>
    .lucis-transition-overlay {
        position: fixed;
        inset: 0;
        background: #F3F4F6;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        opacity: 1;
    }

    .lucis-transition-inner {
        width: min(100%, 360px);
        padding: 1rem;
        text-align: center;
    }

    .lucis-transition-logo-frame {
        position: relative;
        width: 240px;
        height: 240px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lucis-transition-tori,
    .lucis-transition-naga {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        display: block;
        max-width: 100%;
    }

    .lucis-transition-tori {
        width: 165px;
        animation: lucisToriFadeIn 0.55s ease-out 0.05s forwards;
        filter: drop-shadow(0 14px 24px rgba(15, 23, 42, 0.15));
    }

    .lucis-transition-naga {
        width: 200px;
        top: 45%;
        transform: translateX(-50%) translateY(-130px);
        animation: lucisNagaDrop 0.65s ease-out 0.3s forwards;
        filter: drop-shadow(0 14px 24px rgba(14, 60, 110, 0.28));
    }

    .lucis-transition-text-wrap {
        margin-top: 1.25rem;
        width: 100%;
        overflow: hidden;
    }

    .lucis-transition-text {
        width: 100%;
        display: block;
        opacity: 0;
        transform: translateX(-18px);
        animation: lucisTextFadeIn 0.6s ease-out 0.65s forwards;
        filter: drop-shadow(0 0 14px rgba(255, 255, 255, 0.8));
    }

    @keyframes lucisToriFadeIn {
        from { opacity: 0; transform: translateX(-50%) scale(0.86); }
        to { opacity: 1; transform: translateX(-50%) scale(1); }
    }

    @keyframes lucisNagaDrop {
        from { opacity: 0; transform: translateX(-50%) translateY(-110px); }
        to { opacity: 1; transform: translateX(-50%) translateY(-55%); }
    }

    @keyframes lucisTextFadeIn {
        from { opacity: 0; transform: translateX(-18px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div id="lucis-page-overlay" class="lucis-transition-overlay" aria-hidden="true">
    <div class="lucis-transition-inner">
        <div class="lucis-transition-logo-frame">
            <img src="{{ asset('images/tori.png') }}" alt="Tori" class="lucis-transition-tori" />
            <img src="{{ asset('images/naga.png') }}" alt="Naga" class="lucis-transition-naga" />
        </div>
        <div class="lucis-transition-text-wrap">
            <img src="{{ asset('images/teks.png') }}" alt="Lucis_Caelum" class="lucis-transition-text" />
        </div>
    </div>
</div>

<script>
    (function () {
        var overlay = document.getElementById('lucis-page-overlay');
        if (!overlay) return;

        var currentPath = window.location.pathname;
        var prevPath = null;
        var navType = '';

        try {
            prevPath = sessionStorage.getItem('lucis_prev_path');
            sessionStorage.setItem('lucis_prev_path', currentPath);
        } catch (e) {}

        // Cek apakah halaman dibuka lewat tombol Refresh (F5) browser
        if (window.performance && performance.getEntriesByType) {
            var navEntries = performance.getEntriesByType('navigation');
            if (navEntries && navEntries.length > 0) {
                navType = navEntries[0].type; // 'reload', 'navigate', 'back_forward'
            }
        }

        // Tampilkan overlay HANYA jika berpindah dari halaman berbeda DAN bukan reload (F5)
        var isDifferentPage = (prevPath !== null && prevPath !== currentPath);
        var isNotReload = (navType !== 'reload');

        if (isDifferentPage && isNotReload) {
            overlay.style.display = 'flex';
            overlay.style.opacity = '1';

            // Durasi animasi cepat (1.5 detik) agar perpindahan halaman tetap terasa responsif
            var displayDuration = 1500;
            var fadeDuration = 450;

            window.addEventListener('load', function () {
                setTimeout(function () {
                    overlay.style.transition = 'opacity ' + fadeDuration + 'ms ease-out';
                    overlay.style.opacity = '0';
                    setTimeout(function () {
                        overlay.style.display = 'none';
                    }, fadeDuration);
                }, displayDuration);
            });
        } else {
            overlay.style.display = 'none';
        }

        // Mencegah overlay nyangkut saat pengguna menekan tombol Back/Forward cache browser
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                overlay.style.display = 'none';
            }
        });
    })();
</script>
