<style>
#merchant-footer.panganku-footer {
            --footer-green: #44AD4C;
            --footer-cyan: #2EC5CE;
            --footer-border: rgba(255, 255, 255, 0.30);

            background: #009393;

            color: #ffffff;
            padding: 60px 7% 22px;
            margin-top: 80px;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .panganku-footer-container {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 0.8fr 1.1fr 1.3fr;
            gap: 35px;
            max-width: 1400px;
            margin: 0 auto;
            padding-bottom: 45px;
        }

        .panganku-footer-brand {
            max-width: 250px;
        }

        

        

        .panganku-footer-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .panganku-footer-logo:hover {
            color: #ffffff;
        }

        
        .panganku-footer-logo > span {
            color: #44AD4C;
            -webkit-text-stroke: 1.5px #ffffff;
            paint-order: stroke fill;
        }

        
        .panganku-footer-logo > span > span {
            color: #2EC5CE;
            -webkit-text-stroke: 1.5px #ffffff;
            paint-order: stroke fill;
        }

        .panganku-footer-logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            flex-shrink: 0;
        }
        

        .panganku-footer-brand p {
            color: #ffffff;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 17px;
        }

        

        .panganku-footer-column,
        .panganku-footer-sdgs,
        .panganku-footer-about {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .panganku-footer h3 {
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }

        .panganku-footer h3::after {
            content: "";
            display: block;
            width: 28px;
            height: 3px;
            margin-top: 9px;
            border-radius: 10px;
            background: linear-gradient(
                90deg,
                #ffffff,
                #D9FFFF
            );
        }

        

        .panganku-footer-column a {
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 13px;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .panganku-footer-column a:hover {
            color: #D9FFFF;
            transform: translateX(4px);
        }

        

        .panganku-footer-sdgs-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .panganku-footer-sdgs-images img {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
        }

        .panganku-footer-sdgs-images img:hover {
            box-shadow: none;
        }

        

        .panganku-footer-about p {
            color: #ffffff;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        

        .panganku-footer-bottom {
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 22px;
            border-top: 1px solid var(--footer-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .panganku-footer-bottom p,
        .panganku-footer-bottom span {
            color: #ffffff;
            font-size: 12px;
            margin: 0;
        }

        .panganku-footer-bottom span {
            color: #ffffff;
        }

        

        @media (max-width: 1100px) {
            .panganku-footer-container {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .panganku-footer {
                padding: 45px 6% 20px;
            }

            .panganku-footer-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 35px 22px;
            }

            .panganku-footer-brand {
                grid-column: 1 / -1;
                max-width: 100%;
            }

            .panganku-footer-bottom {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 420px) {
            .panganku-footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 30px 15px;
            }

            .panganku-footer-sdgs,
            .panganku-footer-about {
                grid-column: 1 / -1;
            }

            .panganku-footer-sdgs-images img {
                width: 48px;
                height: 48px;
            }
        }

    
#merchant-footer { box-sizing: border-box; width: 100%; background: #009393 !important; border: 0; box-shadow: none; }
#merchant-footer *, #merchant-footer *::before, #merchant-footer *::after { box-sizing: border-box; }
#merchant-footer h3 { margin-top: 0; }
</style>

<footer id="merchant-footer" class="panganku-footer">
        <div class="panganku-footer-container">

            
            <div class="panganku-footer-brand">
                <a href="{{ route('merchant.beranda') }}" class="panganku-footer-logo">
                    <img
                        src="{{ asset('assets/images/logo.webp') }}"
                        onerror="this.hidden=true"
                        alt="Logo PANGANKU"
                    >
                    <span>PANGAN<span>KU</span></span>
                </a>

                <p>Selamatkan pangan, ciptakan perubahan.</p>
            </div>

            
            <div class="panganku-footer-column">
                <h3>Jelajahi</h3>
                <a href="{{ route('merchant.beranda') }}">Beranda</a>
                <a href="{{ route('merchant.pesanan') }}">Pesanan</a>
                <a href="{{ route('merchant.produk') }}">Produk</a>
                <a href="{{ route('merchant.keuangan') }}">Keuangan</a>
                <a href="{{ route('merchant.scan') }}">Scan</a>
            </div>

            
            <div class="panganku-footer-column">
                <h3>Social</h3>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer">TikTok</a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">Facebook</a>
            </div>

            
            <div class="panganku-footer-sdgs">
                <h3>Supporting SDGs</h3>

                <div class="panganku-footer-sdgs-images">
                    <img
                        src="{{ asset('assets/images/goal-02.webp') }}"
                        alt="SDG 2 - Zero Hunger"
                        width="64"
                        height="64"
                        loading="lazy"
                    >

                    <img
                        src="{{ asset('assets/images/goal-12.webp') }}"
                        alt="SDG 12 - Responsible Consumption and Production"
                        width="64"
                        height="64"
                        loading="lazy"
                    >

                    <img
                        src="{{ asset('assets/images/goal-17.webp') }}"
                        alt="SDG 17 - Partnerships for the Goals"
                        width="64"
                        height="64"
                        loading="lazy"
                    >
                </div>
            </div>

            
            <div class="panganku-footer-about">
                <h3>Tentang PANGANKU</h3>

                <p>
                    Platform pangan surplus untuk mendukung konsumsi
                    yang lebih bertanggung jawab dan mengurangi
                    food waste.
                </p>
            </div>

        </div>

        
        <div class="panganku-footer-bottom">
            <p>© {{ date('Y') }} PANGANKU. All Rights Reserved.</p>
            <span>Selamatkan pangan, ciptakan perubahan.</span>
        </div>
    </footer>
