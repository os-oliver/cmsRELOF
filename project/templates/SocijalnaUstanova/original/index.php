<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centar za socijalni rad</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Raleway:ital,wght@0,300;0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style type="text/css">
        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            width: 0;
            opacity: 0;
            padding: 0;
            border: none;
        }

        .search-input.open {
            width: 200px;
            opacity: 1;
            padding: 0.5rem 1rem;
            border: 1px solid #cbd5e1;
        }

        .mobile-dropdown>div:last-child {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }

        .mobile-dropdown.active>div:last-child {
            max-height: 500px;
        }

        .mobile-dropdown.active .mobile-dropdown-chevron {
            transform: rotate(180deg);
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.1);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropdown-item {
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            color: #344e41;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .dropdown-item:hover {
            background-color: #f9f5f0;
            border-left: 3px solid #d4a373;
        }

        @layer utilities {
            .text-shadow {
                text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            }

            .text-shadow-strong {
                text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.6);
            }

            .text-shadow-medium {
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            }

            .artistic-underline {
                background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 20"><path fill="none" stroke="%23d4a373" stroke-width="3" stroke-linecap="round" d="M2,17 C15,17 25,5 40,10 C55,15 65,3 80,8 C95,13 105,5 118,12"/></svg>') bottom center no-repeat;
                background-size: 100% 12px;
                padding-bottom: 12px;
            }

            .nav-link::after {
                content: '';
                display: block;
                width: 0;
                height: 3px;
                background: linear-gradient(to right, #d4a373, #bc6c25);
                transition: width 0.3s;
            }

            .nav-link:hover::after {
                width: 100%;
            }

            /* Remove underline from dropdown buttons */
            button.nav-link::after {
                display: none;
            }

            .artistic-card {
                clip-path: polygon(0 0, 100% 0, 100% 85%, 95% 100%, 0 100%);
                transition: all 0.4s ease;
            }

            .artistic-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.2);
            }

            .artistic-frame {
                position: relative;
            }

            .artistic-frame::before {
                content: '';
                position: absolute;
                top: -15px;
                left: -15px;
                right: -15px;
                bottom: -15px;
                border: 2px solid #d4a373;
                z-index: -1;
                transform: rotate(2deg);
            }

            .artistic-frame::after {
                content: '';
                position: absolute;
                top: -10px;
                left: -10px;
                right: -10px;
                bottom: -10px;
                border: 2px solid #a3b18a;
                z-index: -1;
                transform: rotate(-1deg);
            }

            .category-badge {
                position: absolute;
                top: 15px;
                right: 15px;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                backdrop-filter: blur(4px);
                z-index: 20;
            }

            .hero-gradient {
                background: linear-gradient(135deg, #f5ebe0 0%, #d4a373 100%);
            }

            .mobile-menu {
                transform: translateX(100%);
                transition: transform 0.4s cubic-bezier(0.77, 0, 0.175, 1);
            }

            .mobile-menu.active {
                transform: translateX(0);
            }

            .hamburger span {
                transition: all 0.3s ease;
            }

            .hamburger.active span:nth-child(1) {
                transform: rotate(45deg) translate(6px, 6px);
            }

            .hamburger.active span:nth-child(2) {
                opacity: 0;
            }

            .hamburger.active span:nth-child(3) {
                transform: rotate(-45deg) translate(5px, -5px);
            }

            .section-divider {
                height: 100px;
                background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M1200 120L0 16.48 0 0 1200 0 1200 120z" fill="%23f5ebe0"></path></svg>');
                background-size: 100% 100px;
            }

            .floating {
                animation: floating 6s ease-in-out infinite;
            }

            @keyframes floating {
                0% {
                    transform: translateY(0px);
                }

                50% {
                    transform: translateY(-15px);
                }

                100% {
                    transform: translateY(0px);
                }
            }

            .pulse {
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0% {
                    transform: scale(1);
                    opacity: 0.7;
                }

                50% {
                    transform: scale(1.05);
                    opacity: 1;
                }

                100% {
                    transform: scale(1);
                    opacity: 0.7;
                }
            }

            .fade-in {
                animation: fadeIn 1s ease-in;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            .event-card {
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .event-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 5px;
                background: linear-gradient(to right, #d4a373, #bc6c25);
                transform: translateY(-100%);
                transition: transform 0.3s ease;
            }

            .event-card:hover::before {
                transform: translateY(0);
            }

            .event-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }

            .featured-card {
                transform-style: preserve-3d;
                transform: perspective(1000px);
            }

            .featured-card-content {
                transform: translateZ(30px);
            }

            .gallery-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 15px;
            }

            .gallery-item {
                aspect-ratio: 3/4;
                overflow: hidden;
                position: relative;
            }

            .gallery-item img {
                transition: transform 0.5s ease;
            }

            .gallery-item:hover img {
                transform: scale(1.1);
            }

            .gallery-item::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 60%);
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .gallery-item:hover::after {
                opacity: 1;
            }

            .gallery-item .overlay-content {
                position: absolute;
                bottom: -30px;
                left: 0;
                right: 0;
                padding: 15px;
                z-index: 10;
                transition: bottom 0.3s ease;
                color: white;
            }

            .gallery-item:hover .overlay-content {
                bottom: 0;
            }
        }
    </style>
</head>

<body class="bg-background font-body text-slate min-h-screen overflow-x-hidden">
    <!-- Enhanced Header -->
    <div id="mobileMenu" class="fixed inset-0 z-40 lg:hidden hidden">
        <div class="fixed inset-0 bg-black bg-opacity-50" id="mobileMenuOverlay"></div>
        <div class="fixed top-0 right-0 h-full w-80 max-w-full bg-background shadow-xl transform translate-x-full transition-transform duration-300 ease-in-out"
            id="mobileMenuPanel">
            <div class="p-6">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl text-white font-display font-bold text-slate">Menu</h2>
                    <button id="closeMobileMenu" class="text-slate hover:text-terracotta transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <nav id="navBarIDm" class="space-y-4">
                    <a data-page="Pocetna" href="#"
                        class="flex items-center py-3 px-4 hover:text-primary hover:bg-slate-50 rounded-lg transition-all">
                        <i class="fas fa-home mr-3 text-primary"></i>Početna
                    </a>

                    <!-- O nama dropdown -->
                    <div class="mobile-dropdown">
                        <button
                            class="flex items-center justify-between w-full py-3 px-4 text-slate hover:text-primary hover:bg-slate-50 rounded-lg transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle mr-3 text-primary hover:text-primary"></i>O nama
                            </div>
                            <i class="fas fa-chevron-down text-sm transition-transform duration-200 mobile-dropdown-chevron"></i>
                        </button>
                        <div>
                            <a data-page="Sluzbe" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-user-md mr-2 text-primary"></i>Službe
                            </a>
                            <a data-page="OrganiUpravljanja" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-users-cog mr-2 text-primary"></i>Organi upravljanja
                            </a>
                            <a data-page="OrganizacionaStruktura" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-sitemap mr-2 text-primary"></i>Organizaciona struktura
                            </a>
                            <a data-page="Misija" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-compass mr-2 text-primary"></i>Misija
                            </a>
                            <a data-page="Istorijat" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-history mr-2 text-primary"></i>Istorijat
                            </a>
                            <a data-page="Galerija" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-images mr-2 text-primary"></i>Galerija
                            </a>
                            <a data-page="Pitanja" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-circle-question mr-2 text-primary"></i>Pitanja
                            </a>
                            <a data-page="Informacije" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-bullhorn mr-2 text-primary"></i>Informacije
                            </a>
                        </div>
                    </div>

                    <a data-page="Vesti" href="#"
                        class="flex items-center py-3 px-4 text-slate hover:text-primary hover:bg-background rounded-lg transition-all">
                        <i class="fas fa-newspaper mr-3 text-primary"></i>Vesti
                    </a>

                    <!-- Prava i usluge dropdown -->
                    <div class="mobile-dropdown">
                        <button
                            class="flex items-center justify-between w-full py-3 px-4 text-slate hover:text-primary hover:bg-background rounded-lg transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-hands-helping mr-3 text-primary"></i>Prava i usluge
                            </div>
                            <i class="fas fa-chevron-down text-sm transition-transform duration-200 mobile-dropdown-chevron"></i>
                        </button>
                        <div>
                            <a data-page="Prava" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-balance-scale mr-2 text-primary"></i>Prava
                            </a>
                            <a data-page="Usluge" href="#"
                                class="flex items-center py-2 px-4 text-sm text-slate hover:text-primary transition-colors">
                                <i class="fas fa-concierge-bell mr-2 text-primary"></i>Usluge
                            </a>
                        </div>
                    </div>

                    <a data-page="Dokumenti" href="#"
                        class="flex items-center py-3 px-4 text-slate hover:text-primary hover:bg-background rounded-lg transition-all">
                        <i class="fas fa-folder-open mr-3 text-primary"></i>Dokumenti
                    </a>

                    <a data-page="Obrasci" href="#"
                        class="flex items-center py-3 px-4 text-slate hover:text-primary hover:bg-background rounded-lg transition-all">
                        <i class="fas fa-file-signature mr-2 text-primary"></i>Obrasci
                    </a>

                    <a data-page="Kontakt" href="#"
                        class="flex items-center py-3 px-4 text-slate hover:text-primary hover:bg-background rounded-lg transition-all">
                        <i class="fas fa-address-book mr-3 text-primary"></i>Kontakt
                    </a>
                </nav>
            </div>
        </div>
    </div>
    <div>
        <button id="increaseFontBtn"
            class="fixed bottom-6 z-20 right-6 bg-info hover:bg-info_hover text-white font-bold py-3 px-5 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-info_ring transition"
            aria-label="Increase font size">
            A+
        </button>
    </div>
    <header class="fixed w-full z-50 transition-all duration-300 py-3 backdrop-blur-md shadow-sm bg-background">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo Section -->
            <a href="/" class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white text-2xl mr-4">
                    <img src="" alt="" style="width:75px;height:auto;" />
                </div>
                <div class="hidden sm:block">
                    <h1
                        class="text-base sm:text-lg lg:text-xl xl:text-2xl font-display text-slate font-bold tracking-wider leading-tight">
                        CENTAR ZA SOCIJALNI RAD</h1>
                    <p
                        class="text-xs sm:text-xs lg:text-sm text-primary tracking-widest hidden md:block opacity-80 font-medium">
                        „Ćuprija“</p>
                </div>
                <div class="block sm:hidden">
                    <h1 class="text-base font-display text-slate font-bold tracking-wide">CSR Ćuprija</h1>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav id="navBarID" class="hidden lg:flex items-center space-x-0.5 xl:space-x-1">
                <a href="#"
                    class="nav-link text-slate font-semibold hover:text-primary_hover transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                    <i class="fas fa-home mr-2 text-primary hover:text-primary_hover transition-colors text-sm"></i>
                    <span class="hidden xl:inline text-sm">Početna</span>
                </a>

                <div class="dropdown relative group">
                    <button
                        class="nav-link text-slate font-semibold hover:text-primary_hover transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                        <i class="fas fa-info-circle mr-2 text-primary hover:text-primary_hover transition-colors text-sm"></i>
                        <span class="hidden xl:inline text-sm">O nama</span>
                        <i
                            class="fas fa-chevron-down ml-1 text-xs group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div
                        class="dropdown-menu absolute top-full left-1/2 transform -translate-x-1/2 min-w-max max-w-xs w-auto bg-surface rounded-xl shadow-2xl border border-border_light transition-all duration-300 z-50 py-3 backdrop-blur-sm">
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-user-md mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Službe</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-users-cog mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Organi upravljanja</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-sitemap mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Organizaciona struktura</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-compass mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Misija</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-history mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Istorijat</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-images mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Galerija</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-circle-question mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Pitanja</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-bullhorn mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Informacije</span>
                        </a>
                    </div>
                </div>

                <a href="#"
                    class="nav-link text-slate font-semibold hover:text-primary transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                    <i
                        class="fas fa-newspaper mr-2 text-primary hover:text-primary_hover transition-colors text-sm"></i>
                    <span class="hidden xl:inline text-sm">Vesti</span>
                </a>

                <div class="dropdown relative group">
                    <button
                        class="nav-link text-slate font-semibold hover:text-primary transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                        <i
                            class="fas fa-hands-helping mr-2 text-primary group-hover:text-primary_hover transition-colors text-sm"></i>
                        <span class="hidden xl:inline text-sm">Prava i usluge</span>
                        <i
                            class="fas fa-chevron-down ml-1 text-xs group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div
                        class="dropdown-menu absolute top-full left-1/2 transform -translate-x-1/2 min-w-max max-w-xs w-auto bg-surface rounded-xl shadow-2xl border border-border_light transition-all duration-300 z-50 py-3 backdrop-blur-sm">
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-balance-scale mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Prava</span>
                        </a>
                        <a href="#"
                            class="dropdown-item flex items-center px-5 py-3 hover:text-primary hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-2">
                            <i class="fas fa-concierge-bell mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                            <span class="font-medium">Usluge</span>
                        </a>
                    </div>
                </div>

                <a href="#"
                    class="nav-link text-slate font-semibold hover:text-primary transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                    <i
                        class="fas fa-folder-open mr-2 text-primary group-hover:text-primary_hover transition-colors text-sm"></i>
                    <span class="hidden xl:inline text-sm">Dokumenti</span>
                </a>

                <a href="#"
                    class="nav-link text-slate font-semibold hover:text-primary transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                    <i class="fas fa-file-signature mr-3 text-primary hover:text-primary_hover flex-shrink-0 w-4 text-sm"></i>
                    <span class="font-medium">Obrasci</span>
                </a>

                <a href="#"
                    class="nav-link text-slate font-semibold hover:text-primary transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                    <i
                        class="fas fa-address-book mr-2 text-primary group-hover:text-primary_hover transition-colors text-sm"></i>
                    <span class="hidden xl:inline text-sm">Kontakt</span>
                </a>

                <a href="#" class="hidden">
                    Ankete
                </a>

                <?php
                if (isset($_GET['locale'])) {
                    $_SESSION['locale'] = $_GET['locale'];
                }
                $locale = $_SESSION['locale'] ?? 'sr';

                $languages = [
                    'sr' => ['label' => 'Srpski', 'flag' => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 512 512"><mask id="a"><circle cx="256" cy="256" r="256" fill="#fff"/></mask><g mask="url(#a)"><path fill="#0052b4" d="m0 167 253.8-19.3L512 167v178l-254.9 32.3L0 345z"/><path fill="#d80027" d="M0 0h512v167H0z"/><path fill="#eee" d="M0 345h512v167H0z"/><path fill="#d80027" d="M66.2 144.7v127.7c0 72.6 94.9 95 94.9 95s94.9-22.4 94.9-95V144.7z"/><path fill="#ffda44" d="M105.4 167h111.4v-44.6l-22.3 11.2-33.4-33.4-33.4 33.4-22.3-11.2zm128.3 123.2-72.3-72.4L89 290.2l23.7 23.6 48.7-48.7 48.7 48.7z"/><path fill="#eee" d="M233.7 222.6H200a22.1 22.1 0 0 0 3-11.1 22.3 22.3 0 0 0-42-10.5 22.3 22.3 0 0 0-41.9 10.5 22.1 22.1 0 0 0 3 11.1H89a23 23 0 0 0 23 22.3h-.7c0 12.3 10 22.2 22.3 22.2 0 11 7.8 20 18.1 21.9l-17.5 39.6a72.1 72.1 0 0 0 27.2 5.3 72.1 72.1 0 0 0 27.2-5.3L171.1 289c10.3-2 18.1-11 18.1-21.9 12.3 0 22.3-10 22.3-22.2h-.8a23 23 0 0 0 23-22.3z"/></g></svg>'],
                    'sr-Cyrl' => ['label' => 'Српски', 'flag' => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 512 512"><mask id="a"><circle cx="256" cy="256" r="256" fill="#fff"/></mask><g mask="url(#a)"><path fill="#0052b4" d="m0 167 253.8-19.3L512 167v178l-254.9 32.3L0 345z"/><path fill="#d80027" d="M0 0h512v167H0z"/><path fill="#eee" d="M0 345h512v167H0z"/><path fill="#d80027" d="M66.2 144.7v127.7c0 72.6 94.9 95 94.9 95s94.9-22.4 94.9-95V144.7z"/><path fill="#ffda44" d="M105.4 167h111.4v-44.6l-22.3 11.2-33.4-33.4-33.4 33.4-22.3-11.2zm128.3 123.2-72.3-72.4L89 290.2l23.7 23.6 48.7-48.7 48.7 48.7z"/><path fill="#eee" d="M233.7 222.6H200a22.1 22.1 0 0 0 3-11.1 22.3 22.3 0 0 0-42-10.5 22.3 22.3 0 0 0-41.9 10.5 22.1 22.1 0 0 0 3 11.1H89a23 23 0 0 0 23 22.3h-.7c0 12.3 10 22.2 22.3 22.2 0 11 7.8 20 18.1 21.9l-17.5 39.6a72.1 72.1 0 0 0 27.2 5.3 72.1 72.1 0 0 0 27.2-5.3L171.1 289c10.3-2 18.1-11 18.1-21.9 12.3 0 22.3-10 22.3-22.2h-.8a23 23 0 0 0 23-22.3z"/></g></svg>'],
                    'en' => ['label' => 'English', 'flag' => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 512 512"><mask id="a"><circle cx="256" cy="256" r="256" fill="#fff"/></mask><g mask="url(#a)"><path fill="#eee" d="m0 0 8 22-8 23v23l32 54-32 54v32l32 48-32 48v32l32 54-32 54v68l22-8 23 8h23l54-32 54 32h32l48-32 48 32h32l54-32 54 32h68l-8-22 8-23v-23l-32-54 32-54v-32l-32-48 32-48v-32l-32-54 32-54V0l-22 8-23-8h-23l-54 32-54-32h-32l-48 32-48-32h-32l-54 32L68 0H0z"/><path fill="#0052b4" d="M336 0v108L444 0Zm176 68L404 176h108zM0 176h108L0 68ZM68 0l108 108V0Zm108 512V404L68 512ZM0 444l108-108H0Zm512-108H404l108 108Zm-68 176L336 404v108z"/><path fill="#d80027" d="M0 0v45l131 131h45L0 0zm208 0v208H0v96h208v208h96V304h208v-96H304V0h-96zm259 0L336 131v45L512 0h-45zM176 336 0 512h45l131-131v-45zm160 0 176 176v-45L381 336h-45z"/></g></svg>'],
                ];

                if (!isset($languages[$locale])) {
                    $locale = 'sr';
                }
                ?>
                <div class="locale dropdown nonPage relative group ">
                    <button
                        class="nav-link text-slate font-semibold hover:text-terracotta transition-all duration-200 flex items-center px-3 py-2 rounded-lg hover:bg-background group">
                        <span class="mr-2 flex-shrink-0"><?= $languages[$locale]['flag'] ?></span>
                        <span class="hidden xl:inline text-sm font-medium"><?= $languages[$locale]['label'] ?></span>
                        <i
                            class="fas fa-chevron-down ml-1 text-xs group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div
                        class="dropdown-menu absolute top-full right-0 min-w-max bg-surface rounded-xl shadow-2xl border border-border_light z-50 py-2 backdrop-blur-sm">
                        <?php foreach ($languages as $key => $lang): ?>
                            <a href="?locale=<?= $key ?>" class="locale-link dropdown-item flex items-center px-4 py-3 hover:bg-gradient-to-r hover:from-background hover:to-background_gray text-sm whitespace-nowrap transition-all duration-200 rounded-lg mx-1">
                                <span class="mr-3 flex-shrink-0"><?= $lang['flag'] ?></span>
                                <span class="font-medium"><?= $lang['label'] ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>

            <!-- Search & Mobile Toggle -->
            <div class="flex items-center space-x-1 sm:space-x-3">
                <!-- Search Container -->
                <div class="relative">
                    <button id="searchButton"
                        class="text-secondary_text hover:text-terracotta transition-all duration-200 focus:outline-none p-2 sm:p-2.5 rounded-full hover:bg-background"
                        aria-label="Search">
                        <i class="fas fa-search text-sm sm:text-base"></i>
                    </button>
                    <!-- Enhanced Search Input -->
                    <div id="searchInputContainer"
                        class="absolute right-0 top-full mt-3 hidden opacity-0 transition-all duration-300 ease-in-out z-50 min-w-[280px] sm:min-w-[320px] bg-surface rounded-xl shadow-2xl border border-border_medium overflow-hidden backdrop-blur-sm">
                        <form id="searchForm" class="flex items-center w-full p-2" action="/search" method="GET">
                            <input type="text" name="q" placeholder="Pretražite sadržaj..."
                                class="flex-1 border-0 focus:outline-none focus:ring-0 text-sm px-4 py-2.5 text-text_gray_dark placeholder-text_gray_medium bg-background_gray rounded-lg"
                                id="searchInput" required />
                            <div class="flex items-center space-x-1 ml-2">
                                <button type="submit"
                                    class="text-secondary_text hover:text-terracotta transition-all duration-200 focus:outline-none p-2 rounded-full hover:bg-background_hover w-9 h-9 flex items-center justify-center"
                                    aria-label="Submit search">
                                    <i class="fas fa-search text-sm"></i>
                                </button>
                                <button type="button"
                                    class="text-secondary_text hover:text-primary transition-all duration-200 focus:outline-none p-2 rounded-full hover:bg-background_hover w-9 h-9 flex items-center justify-center"
                                    id="closeSearch" aria-label="Close search">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Enhanced Mobile Menu Button -->
                <button id="hamburger"
                    class="hamburger lg:hidden text-slate w-9 h-9 sm:w-10 sm:h-10 flex flex-col justify-center items-center space-y-1 p-2 rounded-lg hover:bg-background transition-all duration-200">
                    <span class="block w-5 h-0.5 bg-slate rounded transition-all duration-300"></span>
                    <span class="block w-5 h-0.5 bg-slate rounded transition-all duration-300"></span>
                    <span class="block w-5 h-0.5 bg-slate rounded transition-all duration-300"></span>
                </button>
            </div>
        </div>
    </header>




    <!-- Hero Section -->
    <section class="relative min-h-[62rem] flex items-center overflow-visible bg-secondary_background">

        <!-- Background image - CMS editable -->
        <img
            id="g-slider-image-1"
            src="https://picsum.photos/1920/1000"
            alt="Centar za socijalni rad"
            class="absolute inset-0 z-10 w-full h-full object-cover object-center">

        <!-- Overlay -->
        <div class="overlay-blur pointer-events-none absolute inset-0 z-20 backdrop-blur-sm bg-[rgba(11,53,88,0.5)]"></div>

        <div class="relative z-30 w-full max-w-7xl mx-auto px-6 py-24">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 xl:gap-24 items-center">

                <!-- Left content -->
                <div class="max-w-2xl text-white">

                    <span class="block text-sm font-semibold tracking-[0.2em]
                                 uppercase text-white/80 mb-8">
                        Centar za socijalni rad "Ćuprija"
                    </span>

                    <h1 class="font-display font-bold text-5xl sm:text-6xl
                               lg:text-7xl leading-tight tracking-tight">

                        <span class="block">Svaka priča</span>

                        <span class="relative inline-block text-secondary">
                            zaslužuje
                            <svg
                                class="absolute pointer-events-none w-full h-16 -top-1 overflow-visible"
                                viewBox="25 0 250 80"
                                fill="none"
                                preserveAspectRatio="none"
                                aria-hidden="true">
                                <path
                                    d="M12 57 C5 20 75 5 150 9 C230 4 292 24 289 58 C285 91 210 105 139 99 C65 103 13 88 12 57Z"
                                    stroke="#e01878"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                    transform="rotate(-3 150 55)" />
                            </svg>
                        </span>

                        <span class="block">pažnju.</span>
                    </h1>

                    <p class="mt-8 max-w-lg text-lg md:text-xl
                              leading-relaxed text-white/90">
                        Tu smo da saslušamo, razumemo i pružimo
                        podršku pojedincima i porodicama.
                    </p>
                </div>

                <!-- Right content -->
                <div class="w-full max-w-md justify-self-end
                            lg:translate-y-24">

                    <div class="mb-7 text-white">
                        <span class="text-sm font-semibold tracking-[0.2em]
                                     uppercase text-white/75">
                            Informacije i podrška
                        </span>

                        <h2 class="mt-3 text-3xl md:text-4xl
                                   font-display font-semibold leading-tight">
                            Prvi korak ka podršci.
                        </h2>

                        <p class="mt-3 text-white/80 leading-relaxed">
                            Pronađite informacije koje su vam potrebne.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">

                        <a href="/prava-i-usluge/prava"
                            class="group flex items-center gap-4 p-5
                                  bg-surface hover:bg-white transition-colors">

                            <span class="flex items-center justify-center
                                         w-12 h-12 shrink-0
                                         bg-primary/10 text-primary">
                                <i class="fas fa-balance-scale text-xl"></i>
                            </span>

                            <span class="flex-1">
                                <span class="block font-semibold text-primary_text">
                                    Prava
                                </span>
                                <span class="block text-sm mt-1 text-secondary_text">
                                    Informacije o socijalnoj zaštiti
                                </span>
                            </span>

                            <i class="fas fa-arrow-right text-primary
                                      group-hover:translate-x-1 transition-transform"></i>
                        </a>

                        <a href="/prava-i-usluge/usluge"
                            class="group flex items-center gap-4 p-5
                                  bg-surface hover:bg-white transition-colors">

                            <span class="flex items-center justify-center
                                         w-12 h-12 shrink-0
                                         bg-primary/10 text-primary">
                                <i class="fas fa-concierge-bell text-xl"></i>
                            </span>

                            <span class="flex-1">
                                <span class="block font-semibold text-primary_text">
                                    Usluge
                                </span>
                                <span class="block text-sm mt-1 text-secondary_text">
                                    Informacije o socijalnim uslugama
                                </span>
                            </span>

                            <i class="fas fa-arrow-right text-primary
                                      group-hover:translate-x-1 transition-transform"></i>
                        </a>

                        <a href="/obrasci"
                            class="group flex items-center gap-4 p-5
                                  bg-surface hover:bg-white transition-colors">

                            <span class="flex items-center justify-center
                                         w-12 h-12 shrink-0
                                         bg-primary/10 text-primary">
                                <i class="fas fa-file-lines text-xl"></i>
                            </span>

                            <span class="flex-1">
                                <span class="block font-semibold text-primary_text">
                                    Obrasci
                                </span>
                                <span class="block text-sm mt-1 text-secondary_text">
                                    Obrasci i potrebna dokumenta
                                </span>
                            </span>

                            <i class="fas fa-arrow-right text-primary
                                      group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Following section -->
    <section class="relative bg-background pt-32 pb-20 px-6">

        <div class="max-w-7xl mx-auto">
            <div class="max-w-2xl">
                <span class="text-sm font-semibold tracking-[0.2em]
                             uppercase text-primary">
                    Naš pristup
                </span>

                <h2 class="mt-4 text-3xl md:text-4xl font-display
                           font-bold text-primary_text">
                    Svako zaslužuje razumevanje i dostojanstvo.
                </h2>

                <p class="mt-5 text-lg leading-relaxed text-secondary_text">
                    Posvećeni smo pružanju pomoći i podrške kroz
                    individualni pristup, saradnju i razumevanje potreba
                    svakog pojedinca.
                </p>
            </div>
        </div>

    </section>


    <!-- Featured News Section -->
    <section id="vesti" class="py-20 bg-background">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-display font-bold text-slate mb-4 relative inline-block">
                    Najnovije vesti
                    <span class="absolute bottom-0 left-0 right-0 h-1 bg-secondary"></span>
                </h2>
                <p class="text-lg text-secondary_text max-w-2xl mx-auto mt-4">
                    Pratite najnovije vesti i obaveštenja iz našeg centra. Ostanite informisani o svim važnim dešavanjima.
                </p>
            </div>

            <div id="vestiCards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- News 1 -->
                <div class="event-card bg-surface rounded-xl overflow-hidden shadow-md hover:shadow-xl flex flex-col">
                    <div class="h-48 relative">
                        <img id="g-slika" src="https://picsum.photos/600/300?random=10" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-info_bg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div id="g-naziv" class="text-info font-bold">OBAVEŠTENJE</div>
                        </div>
                        <h3 id="g-naslov" class="text-xl font-display font-bold text-slate mb-2">Nova usluga Centra za socijalni rad
                        </h3>
                        <p id="g-tekst" class="text-secondary_text mb-4 line-clamp-3 md:line-clamp-2">Centar za socijalni rad proširuje ponudu usluga novim programom podrške porodicama.</p>
                        <div class="flex justify-between items-center mt-auto">
                            <div class="flex items-center text-sm text-secondary_text">
                                <i class="fas fa-calendar-days mr-2"></i>
                                <span id="g-datum">15. novembar 2024.</span>
                            </div>
                            <a id="g-ovise" href="#"
                                class="inline-flex items-center text-primary font-semibold hover:gap-3 gap-2 transition-all group/link">
                                Pročitaj više
                                <i class="fas fa-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- News 2 -->
                <div class="event-card bg-surface rounded-xl overflow-hidden shadow-md hover:shadow-xl flex flex-col">
                    <div class="h-48 relative">
                        <img src="https://picsum.photos/600/300?random=11" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-success_bg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <span class="text-success font-bold">PROJEKAT</span>
                        </div>
                        <h3 class="text-xl font-display font-bold text-slate mb-2">Uspešno završen projekat podrške mladima</h3>
                        <p class="text-secondary_text mb-4">Program podrške mladima u riziku uspešno je završen uz učešće preko 50 korisnika naših usluga.</p>
                        <div class="flex justify-between items-center mt-auto">
                            <div class="flex items-center text-sm text-secondary_text">
                                <i class="fas fa-calendar-days mr-2"></i>
                                <span>15. novembar 2024.</span>
                            </div>
                            <a href="#"
                                class="inline-flex items-center text-primary font-semibold hover:gap-3 gap-2 transition-all group/link">
                                Pročitaj više
                                <i class="fas fa-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- News 3 -->
                <div class="event-card bg-surface rounded-xl overflow-hidden shadow-md hover:shadow-xl flex flex-col">
                    <div class="h-48 relative">
                        <img src="https://picsum.photos/600/300?random=12" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center mb-3">
                            <div
                                class="w-10 h-10 rounded-full bg-accent_orange_bg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <span class="text-accent_orange font-bold">SARADNJA</span>
                        </div>
                        <h3 class="text-xl font-display font-bold text-slate mb-2">Nova saradnja sa lokalnim organizacijama</h3>
                        <p class="text-secondary_text mb-4">Potpisani su sporazumi o saradnji sa pet lokalnih nevladinih organizacija za unapređenje socijalne zaštite.</p>
                        <div class="flex justify-between items-center mt-auto">
                            <div class="flex items-center text-sm text-secondary_text">
                                <i class="fas fa-calendar-days mr-2"></i>
                                <span>15. novembar 2024.</span>
                            </div>
                            <a href="#"
                                class="inline-flex items-center text-primary font-semibold hover:gap-3 gap-2 transition-all group/link">
                                Pročitaj više
                                <i class="fas fa-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="/vesti" id="vestiView"
                    class="bg-primary text-white px-8 py-4 rounded-full font-medium hover:opacity-90 transition-all inline-flex items-center shadow-lg">
                    <i class="fas fa-newspaper mr-3"></i>
                    Pogledaj sve vesti
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="sluzbe" class="py-20 bg-surface">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-display font-bold text-slate mb-4 relative inline-block">
                    Službe
                    <span class="absolute bottom-0 left-0 right-0 h-1 bg-secondary"></span>
                </h2>
                <p class="text-lg text-secondary_text max-w-2xl mx-auto mt-4">
                    Centar za socijalni rad pruža širok spektar usluga namenjenih različitim kategorijama građana koji se nalaze u stanju socijalne potrebe.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Service 1 -->
                <div class="group">
                    <button class="w-full bg-surface hover:bg-info_light border border-border_medium hover:border-info_ring rounded-xl p-6 transition-all duration-300 hover:shadow-lg text-center">
                        <div class="w-16 h-16 bg-info_light group-hover:bg-info_ring rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                            <i class="fas fa-shield-alt text-info text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-primary_text mb-2">Sigurna dečja kuća</h3>
                        <p class="text-sm text-secondary_text">Zaštićeno stanovanje za decu</p>
                    </button>
                </div>

                <!-- Service 2 -->
                <div class="group">
                    <button class="w-full bg-surface hover:bg-success_lightest border border-border_medium hover:border-success_border rounded-xl p-6 transition-all duration-300 hover:shadow-lg text-center">
                        <div class="w-16 h-16 bg-success_light group-hover:bg-success_lightest rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                            <i class="fas fa-child text-success text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-primary_text mb-2">Zaštita dece i omladine</h3>
                        <p class="text-sm text-secondary_text">Sveobuhvatna zaštita maloletnika</p>
                    </button>
                </div>

                <!-- Service 3 -->
                <div class="group">
                    <button class="w-full bg-surface hover:bg-warning_light border border-border_medium hover:border-warning rounded-xl p-6 transition-all duration-300 hover:shadow-lg text-center">
                        <div class="w-16 h-16 bg-warning_light group-hover:bg-warning_hover rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                            <i class="fas fa-coins text-warning text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-primary_text mb-2">Novčana socijalna pomoć</h3>
                        <p class="text-sm text-secondary_text">Finansijska podrška porodicama</p>
                    </button>
                </div>

                <!-- Service 4 -->
                <div class="group">
                    <button class="w-full bg-surface hover:bg-accent_purple_light border border-border_medium hover:border-accent_purple_border rounded-xl p-6 transition-all duration-300 hover:shadow-lg text-center">
                        <div class="w-16 h-16 bg-accent_purple_light group-hover:bg-accent_purple_border rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                            <i class="fas fa-user-friends text-accent_purple text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-primary_text mb-2">Zaštita odraslih i starih</h3>
                        <p class="text-sm text-secondary_text">Podrška za odrasle i starije</p>
                    </button>
                </div>
            </div>

            <div class="text-center">
                <a data-page="Sluzbe" href="/o-nama/sluzbe" class="bg-primary text-white px-8 py-4 rounded-full font-medium hover:opacity-90 transition-all inline-flex items-center shadow-lg">
                    <i class="fas fa-hands-helping mr-3"></i>
                    Saznaj više o našim službama
                </a>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-primary text-white pt-20 pb-10">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white text-2xl mr-4">
                            <img src="" alt="" style="width:75px;height:auto;" />
                        </div>
                        <h3 class="text-xl font-display font-bold">Centar za socijalni rad „Ćuprija“</h3>
                    </div>
                    <p class="text-white mb-4">
                        Zajedno gradimo sigurnije okruženje i pružamo podršku onima kojima je potrebna.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-display font-bold mb-6">Naše službe</h4>
                    <ul class="space-y-3">
                        <li><a href="/ankete" class="text-white hover:text-secondary transition-colors">Ankete o zadovoljstvu korisnika</a></li>
                        <li><a href="https://www.minrzs.gov.rs/" class="text-white hover:text-secondary transition-colors">Ministarstvo za rad, zapošljavanjе, boračka i socijalna pitanja</a></li>
                        <li><a href="https://www.zavodsz.gov.rs/" class="text-white hover:text-secondary transition-colors">Republički zavod za socijalnu zaštitu</a></li>
                        <li><a href="https://www.komorasz.rs/" class="text-white hover:text-secondary transition-colors">Komora Socijalne Zaštite</a></li>
                        <li><a href="/prava-i-usluge/prava" class="text-white hover:text-secondary transition-colors">Prava</a></li>
                        <li><a href="/prava-i-usluge/usluge" class="text-white hover:text-secondary transition-colors">Usluge</a></li>
                        <li><a href="/obrasci" class="text-white hover:text-secondary transition-colors">Obrasci</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-display font-bold mb-6">Kontakt informacije</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-white mt-1 mr-3"></i>
                            <span>Cara Lazara 89, 35230 Ćuprija</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-white mt-1 mr-3"></i>
                            <span>035/847-0533</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-white mt-1 mr-3"></i>
                            <span>035/847-6547</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope text-white mt-1 mr-3"></i>
                            <span data-translate="off">cuprija.csr@minrzs.gov.rs</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-clock text-white mt-1 mr-3"></i>
                            <span>
                                Ponedeljak - Petak: 07:30 - 15:30<br>
                            </span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-display font-bold mb-6">Lokacija</h4>
                    <div class="bg-white/10 rounded-xl overflow-hidden" style="aspect-ratio: 16/9;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2873.1996937041176!2d21.378710299999998!3d43.93454070000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4756bf3e64d5417f%3A0xf34717ac6e904a10!2z0KbQtdC90YLQsNGAINC30LAg0YHQvtGG0LjRmNCw0LvQvdC4INGA0LDQtCwg0IvRg9C_0YDQuNGY0LA!5e0!3m2!1ssr!2srs!4v1795537865365!5m2!1ssr!2srs"
                            class="w-full h-full" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center border-t border-white pt-8 text-center text-white/80 text-sm">
                <img src="/assets/img/SECO-logo-640px-white.png" alt="SECO logo"
                    class="w-full max-w-md md:max-w-lg h-auto mb-4">
                <p> Izradu ovog veb-sajta omogućila je Vlada Švajcarske. Objavljeni sadržaj ne predstavlja nužno
                    zvanični stav Vlade Švajcarske.</p>
            </div>

            <div class="pt-8 text-center text-white/80 text-sm">
                <p>&copy; 2026 Centar za socijalni rad "Ćuprija". Sva prava zadržana.</p>
            </div>
        </div>
    </footer>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#1a67ab',
                        'primary_hover': '#14558f',
                        'secondary': '#e01878',
                        'secondary_hover': '#bd1263',
                        'accent': '#ff99ce',
                        'accent_hover': '#f578b9',
                        'primary_text': '#334155',
                        'secondary_text': '#64748b',
                        'background': '#f0f8fd',
                        'secondary_background': '#ffffff',
                        'surface': '#ffffff',
                        'info': '#2563eb',
                        'info_bg': '#3b82f6',
                        'info_hover': '#1d4ed8',
                        'info_light': '#eff6ff',
                        'info_ring': '#93c5fd',
                        'success': '#16a34a',
                        'success_bg': '#22c55e',
                        'success_light': '#dcfce7',
                        'success_lightest': '#f0fdf4',
                        'success_border': '#86efac',
                        'warning': '#ca8a04',
                        'warning_light': '#fef9c3',
                        'warning_hover': '#a16207',
                        'accent_orange': '#ea580c',
                        'accent_orange_bg': '#f97316',
                        'accent_purple': '#9333ea',
                        'accent_purple_light': '#f3e8ff',
                        'accent_purple_border': '#d8b4fe',
                        'text_gray_dark': '#374151',
                        'text_gray_medium': '#6b7280',
                        'background_gray': '#f9fafb',
                        'background_hover': '#f3f4f6',
                        'border_light': '#f3f4f6',
                        'border_medium': '#e5e7eb',
                        'white': '#ffffff',
                        'black': '#000000',
                        'slate': '#2F4F4F',
                        'paper': '#f5ebe0',
                        'terracotta': '#bc6c25',
                        'deep-teal': '#2a9d8f',
                        'crimson': '#8d1b3d',
                    },
                    fontFamily: {
                        'heading': ['Playfair Display', 'serif'],
                        'heading2': ['Crimson Pro', 'serif'],
                        'body': ['Raleway', 'sans-serif'],
                        'display': ['Playfair Display', 'serif'],
                        'crimson': ['Crimson Pro', 'serif'],
                    },
                    backgroundImage: {
                        'art-pattern': "url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmNWViZTAiPjxwYXRoIGQ9Ik0wIDBoNDB2NDBIMHoiLz48L2c+PHBhdGggZD0iTTAgMGg0MHY0MEgweiIgZmlsbD0idXJsKCNhKSIvPjxwYXRoIGQ9Ik0wIDBoMjB2MjBIMHoiIGZpbGw9IiNkNGExYjEiIG9wYWNpdHk9Ii4xIi8+PHBhdGggZD0iTTIwIDBoMjB2MjBIMjB6IiBmaWxsPSIjYTNiMThhIiBvcGFjaXR5PSIuMSIvPjxwYXRoIGQ9Ik0wIDIwaDIwdjIwSDB6IiBmaWxsPSIjYjk3YzVkIiBvcGFjaXR5PSIuMSIvPjxwYXRoIGQ9Ik0yMCAyMGgyMHYyMEgyMHoiIGZpbGw9IiMzNDRlNDEiIG9wYWNpdHk9Ii4xIi8+PC9nPjwvc3ZnPg==')",
                        'brush-stroke': "url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 400 40\" width=\"400\" height=\"40\"><path d=\"M20,20 C50,5 100,35 150,20 C200,5 250,35 300,20 C350,5 380,35 380,20\" fill=\"none\" stroke=\"%23d4a373\" stroke-width=\"10\" stroke-linecap=\"round\"/></svg>')",
                    }
                }
            }
        }

        const btn = document.getElementById('increaseFontBtn');

        let currentSize = 16; // initial font size in px
        let step = 2; // px to increase or decrease per click
        let maxSteps = 3; // max increments before toggling direction
        let count = 0; // how many increments or decrements done
        let increasing = true; // track if currently increasing font size

        btn.addEventListener('click', () => {
            if (increasing) {
                currentSize += step;
                count++;
                if (count === maxSteps) {
                    increasing = false;
                    btn.textContent = 'A-'; // change button to decrease
                }
            } else {
                currentSize -= step;
                count--;
                if (count === 0) {
                    increasing = true;
                    btn.textContent = 'A+'; // change button back to increase
                }
            }
            // Apply font size to body (all page)
            document.body.style.fontSize = currentSize + 'px';
        });

        const mobileDropdownToggles = document.querySelectorAll('.mobile-dropdown button');

        mobileDropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const dropdown = toggle.closest('.mobile-dropdown');
                dropdown.classList.toggle('active');
            });
        });
        document.getElementById('searchButton').addEventListener('click', function() {
            const container = document.getElementById('searchInputContainer');
            const input = document.getElementById('searchInput');

            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                setTimeout(() => {
                    container.classList.remove('opacity-0');
                    input.focus();
                }, 10);
            }
        });

        document.getElementById('closeSearch').addEventListener('click', function() {
            const container = document.getElementById('searchInputContainer');
            container.classList.add('opacity-0');
            setTimeout(() => {
                container.classList.add('hidden');
            }, 300);
        });

        document.addEventListener('click', function(e) {
            const searchContainer = document.getElementById('searchInputContainer');
            const searchButton = document.getElementById('searchButton');

            if (!searchContainer.contains(e.target) && !searchButton.contains(e.target)) {
                searchContainer.classList.add('opacity-0');
                setTimeout(() => {
                    searchContainer.classList.add('hidden');
                }, 300);
            }
        });
        // Close search input
        closeSearch.addEventListener('click', () => {
            searchInputContainer.classList.add('opacity-0');
            searchInputContainer.classList.add('translate-x-2');
            searchInput.classList.add('w-0');
            searchInput.classList.add('opacity-0');
            searchButton.classList.remove("invisible");

            setTimeout(() => {
                searchInputContainer.classList.add('hidden');
                searchInput.value = '';
            }, 300);
        });
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('bg-white/90', 'backdrop-blur-md', 'shadow-sm');
            } else {
                header.classList.remove('bg-white/90', 'backdrop-blur-md', 'shadow-sm');
            }
        });

        // Animation for cards on hover
        document.querySelectorAll('.artistic-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-10px)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });

        // Mobile menu toggle
        // Mobile Menu JavaScript
        // Get elements
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuPanel = document.getElementById('mobileMenuPanel');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

        // Function to open mobile menu
        function openMobileMenu() {
            mobileMenu.classList.remove('hidden');
            // Use setTimeout to ensure the display change takes effect before animation
            setTimeout(() => {
                mobileMenuPanel.classList.remove('translate-x-full');
            }, 10);
            // Prevent body scroll when menu is open
            document.body.style.overflow = 'hidden';
            // Add active class to hamburger
            hamburger.classList.add('active');
        }

        // Function to close mobile menu
        function closeMobileMenuFunc() {
            mobileMenuPanel.classList.add('translate-x-full');
            // Wait for animation to complete before hiding
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
            }, 300);
            // Restore body scroll
            document.body.style.overflow = '';
            // Remove active class from hamburger
            hamburger.classList.remove('active');
        }

        // Event listeners
        if (hamburger) {
            hamburger.addEventListener('click', function(e) {
                e.stopPropagation();
                if (mobileMenu.classList.contains('hidden')) {
                    openMobileMenu();
                } else {
                    closeMobileMenuFunc();
                }
            });
        }

        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
        }

        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenuFunc);
        }

        // Close menu when clicking on menu links (except dropdown buttons)
        const menuLinks = document.querySelectorAll('#mobileMenu nav a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Close menu after a short delay to allow for navigation
                setTimeout(closeMobileMenuFunc, 150);
            });
        });

        // Close menu on window resize if screen becomes large
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024 && !mobileMenu.classList.contains('hidden')) {
                closeMobileMenuFunc();
            }
        });

        // Handle escape key to close menu
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                closeMobileMenuFunc();
            }
        });

        // Prevent menu panel clicks from closing the menu
        if (mobileMenuPanel) {
            mobileMenuPanel.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // Initialize animations when elements come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.event-card, .gallery-item, .section-divider').forEach(el => {
            observer.observe(el);
        });

        // Ensure language links always trigger full page reload
        document.querySelectorAll('.locale-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Allow default behavior (full page reload)
                // This ensures the PHP session gets the new locale value
                return true;
            });
        });
    </script>
</body>

</html>