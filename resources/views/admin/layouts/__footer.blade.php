<footer class="admin-footer">
    <div class="footer">
        <div class="footer-brand">
            {{-- <span class="footer-mark" aria-hidden="true">Q</span> --}}
            <span class="footer-copy">
                <span class="footer-name">Quin Salon</span>
                <span class="footer-caption">Panel administrasi</span>
            </span>
        </div>

        <span class="footer-edition" aria-hidden="true">&copy; {{ now()->year }} Quin Salon. Hak Cipta Dilindungi &middot; Crafted by QuinCode</span>

        <div class="footer-meta">
            <a href="{{ route('home') }}" target="_blank" rel="noopener">
                Lihat situs
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</footer>
