
<footer class="mealora-customer-footer">

    {{-- FOOTER MAIN --}}
    <div class="footer-main">

        {{-- BRAND --}}
        <div class="footer-brand-section">

            <a href="{{ route('home') }}" class="footer-logo">

                <span class="footer-logo-icon">
                    <i class="fa-solid fa-utensils"></i>
                </span>

                <span class="footer-logo-text">
                    MEALO<span>RA</span>
                </span>

            </a>

            <p class="footer-description">
                Temukan makanan favoritmu, nikmati pengalaman memesan
                makanan yang mudah, praktis, dan menyenangkan bersama MEALORA.
            </p>

            <div class="footer-socials">

                <a href="#" aria-label="Instagram" title="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#" aria-label="Facebook" title="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#" aria-label="TikTok" title="TikTok">
                    <i class="fa-brands fa-tiktok"></i>
                </a>

                <a href="#" aria-label="WhatsApp" title="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

            </div>

        </div>


        {{-- QUICK LINKS --}}
        <div class="footer-link-section">

            <h4>Jelajahi MEALORA</h4>

            <a href="{{ url('/products') }}">Semua Makanan</a>
            <a href="{{ url('/merchants') }}">Restoran & Merchant</a>
            <a href="{{ url('/eco-food') }}">Eco Food</a>
            <a href="{{ url('/promo') }}">Promo & Voucher</a>
            <a href="{{ url('/menu-ai') }}">Rekomendasi Menu AI</a>

        </div>


        {{-- CUSTOMER SERVICE --}}
        <div class="footer-link-section">

            <h4>Layanan Pelanggan</h4>

            <a href="{{ url('/my-orders') }}">Pesanan Saya</a>
            <a href="{{ url('/notifications') }}">Notifikasi</a>
            <a href="{{ url('/profile') }}">Profil Saya</a>
            <a href="{{ url('/komunitas') }}">Komunitas MEALORA</a>

        </div>


        {{-- CONTACT --}}
        <div class="footer-contact-section">

            <h4>Hubungi Kami</h4>

            <p>
                <i class="fa-solid fa-envelope"></i>
                <span>Informasi melalui platform MEALORA</span>
            </p>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                <span>Layanan pemesanan makanan online</span>
            </p>

            <div class="footer-service-badge">
                <span class="service-status-dot"></span>
                MEALORA Customer Experience
            </div>

        </div>

    </div>


    {{-- FOOTER DIVIDER --}}
    <div class="footer-divider"></div>


    {{-- FOOTER BOTTOM --}}
    <div class="footer-bottom">

        <div class="footer-copyright">
            © {{ date('Y') }} <strong>MEALORA</strong>.
            All rights reserved.
        </div>

        <div class="footer-bottom-links">
            <a href="{{ url('/') }}">Beranda</a>
            <span>•</span>
            <a href="{{ url('/profile') }}">Akun Saya</a>
        </div>

        <div class="footer-made-with">
            Made with
            <i class="fa-solid fa-heart"></i>
            for food lovers
        </div>

    </div>

</footer>


<style>

/* =========================================================
   MEALORA CUSTOMER FOOTER
========================================================= */

.mealora-customer-footer {
    width: 100%;
    padding: 35px 40px 20px;

    background: #FFFFFF;
    border-top: 1px solid #E9EDF5;
}


/* =========================================================
   FOOTER MAIN
========================================================= */

.footer-main {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
    gap: 35px;

    max-width: 1600px;
    margin: 0 auto;
}


/* =========================================================
   BRAND
========================================================= */

.footer-logo {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.footer-logo-icon {
    width: 39px;
    height: 39px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: white;
    background: linear-gradient(135deg, #2455D6, #173EA9);

    font-size: 16px;

    box-shadow: 0 5px 14px rgba(36,85,214,.2);
}

.footer-logo-text {
    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -.7px;
}

.footer-logo-text span {
    color: #FFB547;
}

.footer-description {
    max-width: 280px;

    margin-top: 15px;

    color: #8490A5;

    font-size: 11px;
    line-height: 1.9;
}


/* =========================================================
   SOCIAL MEDIA
========================================================= */

.footer-socials {
    display: flex;
    align-items: center;
    gap: 9px;

    margin-top: 18px;
}

.footer-socials a {
    width: 33px;
    height: 33px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #E9EDF5;
    border-radius: 9px;

    color: #738099;
    background: #FFFFFF;

    font-size: 13px;

    transition: all .22s ease;
}

.footer-socials a:hover {
    color: white;
    background: #2455D6;
    border-color: #2455D6;

    transform: translateY(-3px);
}


/* =========================================================
   FOOTER LINKS
========================================================= */

.footer-link-section,
.footer-contact-section {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}

.footer-link-section h4,
.footer-contact-section h4 {
    margin-bottom: 5px;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 800;
}

.footer-link-section a {
    color: #8490A5;
    font-size: 11px;

    transition: all .2s ease;
}

.footer-link-section a:hover {
    color: #2455D6;
    transform: translateX(3px);
}


/* =========================================================
   CONTACT
========================================================= */

.footer-contact-section p {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    color: #8490A5;
    font-size: 10px;
    line-height: 1.7;
}

.footer-contact-section p i {
    margin-top: 2px;

    color: #2455D6;
    font-size: 13px;
}

.footer-service-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    margin-top: 5px;
    padding: 8px 11px;

    border-radius: 8px;

    color: #16875A;
    background: #EAF8F1;

    font-size: 9px;
    font-weight: 700;
}

.service-status-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;
    background: #16A36A;

    box-shadow: 0 0 0 3px rgba(22,163,106,.12);
}


/* =========================================================
   DIVIDER
========================================================= */

.footer-divider {
    width: 100%;
    height: 1px;

    max-width: 1600px;
    margin: 28px auto 18px;

    background: #EDF0F6;
}


/* =========================================================
   FOOTER BOTTOM
========================================================= */

.footer-bottom {
    max-width: 1600px;
    margin: 0 auto;

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.footer-copyright,
.footer-bottom-links,
.footer-made-with {
    color: #9AA5B8;
    font-size: 10px;
}

.footer-copyright strong {
    color: #2455D6;
    font-weight: 800;
}

.footer-bottom-links {
    display: flex;
    align-items: center;
    gap: 9px;
}

.footer-bottom-links a {
    color: #738099;
    transition: .2s;
}

.footer-bottom-links a:hover {
    color: #2455D6;
}

.footer-made-with {
    display: flex;
    align-items: center;
    gap: 5px;
}

.footer-made-with i {
    color: #F06475;
    font-size: 10px;
}


/* =========================================================
   RESPONSIVE TABLET
========================================================= */

@media (max-width: 1100px) {

    .mealora-customer-footer {
        padding: 30px 25px 20px;
    }

    .footer-main {
        grid-template-columns: 1.3fr 1fr 1fr;
        gap: 30px;
    }

    .footer-contact-section {
        grid-column: 1 / -1;
    }

}


/* =========================================================
   RESPONSIVE MOBILE
========================================================= */

@media (max-width: 650px) {

    .mealora-customer-footer {
        padding: 27px 17px 18px;
    }

    .footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 28px 18px;
    }

    .footer-brand-section {
        grid-column: 1 / -1;
    }

    .footer-description {
        max-width: 100%;
    }

    .footer-contact-section {
        grid-column: 1 / -1;
    }

    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

}

@media (max-width: 380px) {

    .footer-main {
        grid-template-columns: 1fr;
    }

    .footer-brand-section,
    .footer-contact-section {
        grid-column: auto;
    }

}

</style>
