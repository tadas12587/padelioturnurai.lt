{{-- Android: the counterpart of iPhone Safari's own app bar. Only once the app is public on Google Play. --}}
<div id="android-app-bar" hidden role="region" aria-label="Programėlė „Padelio turnyrai“"
     style="position:fixed;left:0;right:0;bottom:0;z-index:45;background:#0E2C30;border-top:1px solid rgba(217,244,90,.35);padding:8px 12px calc(8px + env(safe-area-inset-bottom));color:#EAF3F1">
    <div style="display:flex;align-items:center;gap:10px;max-width:620px;margin:0 auto">
        <img src="{{ route('push.icon', 192) }}" alt="" width="40" height="40" loading="lazy" style="width:40px;height:40px;border-radius:10px;flex:none">
        <span style="flex:1;min-width:0;font-size:.875rem;line-height:1.25"><b>Padelio turnyrai</b><br><span style="color:#A9C4BE">{{ app()->getLocale() === 'en' ? 'Free app' : 'Nemokama programėlė' }}</span></span>
        <a href="{{ \App\Services\PlayStore::URL }}" target="_blank" rel="noopener" data-days="60"
           style="flex:none;display:flex;align-items:center;min-height:44px;padding:0 14px;border-radius:12px;background:#D9F45A;color:#17230a;font-weight:700;font-size:.875rem;text-decoration:none">{{ app()->getLocale() === 'en' ? 'Install' : 'Atsisiųsti' }}</a>
        <button type="button" data-days="14" aria-label="{{ app()->getLocale() === 'en' ? 'Close' : 'Uždaryti' }}"
                style="flex:none;width:44px;height:44px;border:0;background:none;color:#A9C4BE;cursor:pointer">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="margin:auto"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
</div>
<script>
(function () {
    var bar = document.getElementById('android-app-bar'), KEY = 'appPromo:until'; // same key as the schedule page's sheet
    if (!/Android/i.test(navigator.userAgent) || matchMedia('(display-mode: standalone)').matches) return;
    try { if (sessionStorage.getItem('fromApp') === '1' || Date.now() < Number(localStorage.getItem(KEY) || 0)) return; } catch (e) {}
    bar.hidden = false;
    bar.addEventListener('click', function (e) {
        var el = e.target.closest('[data-days]');
        if (!el) return;
        bar.hidden = true;
        try { localStorage.setItem(KEY, String(Date.now() + el.dataset.days * 864e5)); } catch (e) {}
    });
})();
</script>
