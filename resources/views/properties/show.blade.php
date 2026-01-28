@extends('layouts.public')

@section('content')
<style>
    /* Fixed Gallery - Contained and Responsive */
    .gallery-container {
        position: relative;
        background: #000;
        width: 100%;
        max-width: 100%;
        border-radius: 24px 24px 0 0;
        overflow: hidden;
        margin: 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .main-image-viewport {
        position: relative;
        height: 550px; /* Grand et impactant sur PC */
        width: 100%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0f172a;
    }
    .main-image-viewport img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Responsive Breakpoints tailored */
    @media (max-width: 992px) {
        .details-grid { 
            display: flex !important;
            flex-direction: column !important;
            gap: 3rem !important;
            align-items: stretch !important; /* Fix mobile alignment (removes left drift) */
        }
        .main-image-viewport { height: 350px; }
        .container { 
            padding-left: 1.5rem !important; 
            padding-right: 1.5rem !important;
        }
        
        /* Force Centering on Mobile */
        .sidebar-contact-wrapper {
            margin: 0 auto;
            width: 100%;
            max-width: 500px;
        }

        /* Mobile Font Reductions */
        h1 { font-size: 1.5rem !important; }
        h2 { font-size: 1.3rem !important; }
        .gallery-container + div { padding: 1.5rem !important; } /* Target the padding: 3.5rem div */
        
        /* Prevent Overflow */
        .title-col, .price-col {
            min-width: 100% !important;
        }
        
        /* Price Box Reduction */
        .price-box-mobile div:first-child { font-size: 1.8rem !important; }
    }

    @media (max-width: 480px) {
        .container { 
            padding-left: 1rem !important; 
            padding-right: 1rem !important;
        }
        .main-image-viewport { height: 250px; }
        h1 { font-size: 1.6rem !important; }
    }

    /* Logo Vertical Fix */
    nav .logo i {
        display: inline-flex;
        align-items: center;
        vertical-align: middle;
        margin-top: -3px; 
    }

    /* Logo Fix */
    .logo i {
        display: inline-flex;
        align-items: center;
        vertical-align: middle;
        margin-top: -4px;
    }

    /* GALLERY & LIGHTBOX STYLES */
    .main-image-viewport img {
        transition: opacity 0.3s ease-in-out;
    }

    .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        font-size: 1.2rem;
        color: var(--primary-dark);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 10;
        transition: all 0.2s;
        opacity: 0.8;
    }
    .nav-btn:hover {
        opacity: 1;
        transform: translateY(-50%) scale(1.1);
        background: white;
    }
    .prev-btn { left: 20px; }
    .next-btn { right: 20px; }

    .thumb-track-container {
        display: flex;
        gap: 10px;
        padding: 15px;
        background: #f8fafc;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: thin;
    }
    .thumb-item {
        width: 80px; 
        height: 60px; 
        flex-shrink: 0; 
        border-radius: 8px; 
        overflow: hidden; 
        cursor: pointer; 
        opacity: 0.6; 
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    .thumb-item.active, .thumb-item:hover {
        opacity: 1;
        border-color: var(--secondary-main);
        transform: scale(1.05);
    }

    /* LIGHTBOX */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 2000;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .lightbox img {
        max-width: 90%;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 0 50px rgba(0,0,0,0.5);
        transition: opacity 0.2s;
    }
    .lightbox-close {
        position: absolute;
        top: 30px;
        right: 30px;
        color: white;
        font-size: 3rem;
        cursor: pointer;
        z-index: 2001;
        line-height: 1;
        transition: transform 0.2s;
    }
    .lightbox-close:hover {
        transform: rotate(90deg);
        color: var(--danger-main);
    }
</style>
@php 
    $allPhotos = $property->photos;
    $firstPhoto = count($allPhotos) > 0 ? asset('storage/' . $allPhotos[0]->path) : 'https://placehold.co/800x600?text=Pas+d\'image';
@endphp

<section class="section" style="background:#f1f5f9; padding-top: 3rem; padding-bottom: 5rem; overflow-x: hidden;">
    <div class="container" style="max-width: 1400px; margin: 0 auto;">
        <div class="details-grid" style="display: grid; grid-template-columns: 1fr minmax(320px, 400px); gap: 3rem; align-items: start;">
        
        <!-- Left Side: Main Content -->
        <div data-aos="fade-up">
            <div style="background:white; border-radius:24px; overflow:hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.08);">
                
                <div class="gallery-container">
                    
                    <div class="main-image-viewport" id="mainImageContainer" onclick="openLightbox()">
                        <img id="mainDisplayImage" src="{{ $firstPhoto }}" alt="{{ $property->title }}">
                        
                        @if(count($allPhotos) > 1)
                            <button class="nav-btn prev-btn" onclick="event.stopPropagation(); changeImage(-1)"><i class="fas fa-chevron-left"></i></button>
                            <button class="nav-btn next-btn" onclick="event.stopPropagation(); changeImage(1)"><i class="fas fa-chevron-right"></i></button>
                        @endif
                    </div>

                    @if(count($allPhotos) > 1)
                    <div class="thumb-track-container" id="thumbTrack">
                        @foreach($allPhotos as $index => $photo)
                            <div class="thumb-item {{ $index === 0 ? 'active' : '' }}" onclick="setActiveImage({{ $index }})" data-index="{{ $index }}">
                                <img src="{{ asset('storage/' . $photo->path) }}" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                
                <div style="padding: 3.5rem;">
                    <!-- Title and Price Section -->
                    <!-- Title and Price Section -->
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:3.5rem; flex-wrap: wrap; gap: 2rem;">
                        <div class="title-col" style="flex:1; min-width: 300px;">
                            <div style="margin-bottom:1.5rem;">
                                <span style="background:var(--secondary-main); color:white; padding:0.5rem 1.5rem; border-radius:30px; font-size:0.85rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; box-shadow: var(--shadow-small);">
                                    {{ $property->type }}
                                </span>
                            </div>
                            <h1 style="font-size: clamp(2.2rem, 5vw, 3.5rem); color: var(--primary-dark); margin-bottom: 1rem; font-weight: 800; line-height: 1.1; letter-spacing: -1px;">{{ $property->title }}</h1>
                            <p style="color:var(--text-muted); font-size:1.2rem; display:flex; align-items:center; gap:0.7rem; font-weight: 600;">
                                <i class="fas fa-map-marker-alt" style="color: var(--secondary-main)"></i> {{ $property->neighborhood }}, {{ $property->city }}
                                @if($property->university_proximity)
                                    <span style="color:#e2e8f0; margin: 0 0.5rem;">|</span>
                                    <span style="color:var(--primary-dark); font-weight:700"><i class="fas fa-university"></i> {{ $property->university_proximity }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="price-col" style="text-align:left; min-width: 250px;">
                            <div class="price-box-mobile" style="background:var(--primary-dark); padding:2rem; border-radius:32px; color:white; box-shadow: var(--shadow-premium); border: 1px solid rgba(255,255,255,0.1);">
                                <div style="font-size:2.5rem; font-weight:900; color:var(--secondary-main); line-height: 1;">
                                    {{ number_format($property->public_price ?? $property->monthly_rent, 0, ',', ' ') }} <span style="font-size:1rem; color:white; opacity: 0.8;">FCFA/mois</span>
                                </div>
                                <div style="opacity:0.7; font-size:0.9rem; font-weight: 700; margin-top: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Loyer final garanti</div>
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 1rem; margin-bottom:3.5rem;">
                        <div class="prop-badge"><i class="fas fa-hashtag" style="color: var(--secondary-main)"></i> {{ $property->rooms }} {{ $property->rooms > 1 ? 'Pièces' : 'Pièce' }}</div>
                        <div class="prop-badge"><i class="fas fa-calendar-alt" style="color: var(--secondary-main)"></i> {{ $property->months_advance }} Mois d'av.</div>
                        <div class="prop-badge"><i class="fas fa-couch" style="color: var(--secondary-main)"></i> {{ $property->is_furnished ? 'Meublé' : 'Non meublé' }}</div>
                        <div class="prop-badge"><i class="fas fa-shield-alt" style="color: var(--secondary-main)"></i> Sécurisé</div>
                    </div>

                    <div style="margin-bottom:4rem;">
                        <h2 style="font-size:1.8rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:1rem;">
                            <span style="width:35px; height:5px; background:var(--secondary); border-radius:5px;"></span>
                            Description du bien
                        </h2>
                        <p style="white-space: pre-line; color:var(--text-main); font-size:1.15rem; line-height:1.8; opacity:0.9;">{{ $property->description }}</p>
                    </div>

                    <div>
                        <h2 style="font-size:1.8rem; margin-bottom:2rem; display:flex; align-items:center; gap:1rem; font-weight: 800;">
                            <span style="width:35px; height:5px; background:var(--secondary-main); border-radius:5px;"></span>
                            Commodités
                        </h2>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.5rem;">
                            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:#f8fafc; border-radius:20px; border: 1px solid #f1f5f9;">
                                <div style="width:45px; height:45px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--secondary-main); box-shadow: var(--shadow-small);">
                                    <i class="fas fa-bath"></i>
                                </div>
                                <div>
                                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight: 600;">Douche & Toilettes</div>
                                    <div style="font-weight:800; color: var(--primary-dark);">{{ ucfirst($property->bathroom_type) }}</div>
                                </div>
                            </div>
                            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:#f8fafc; border-radius:20px; border: 1px solid #f1f5f9;">
                                <div style="width:45px; height:45px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color: {{ $property->has_garage ? 'var(--secondary-main)' : '#cbd5e1' }}; box-shadow: var(--shadow-small);">
                                    <i class="fas fa-car-side"></i>
                                </div>
                                <div>
                                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight: 600;">Parking / Garage</div>
                                    <div style="font-weight:800; color: var(--primary-dark);">{{ $property->has_garage ? 'Disponible' : 'Indisponible' }}</div>
                                </div>
                            </div>
                            <!-- Chambres & Salon -->
                            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:#f8fafc; border-radius:20px; border: 1px solid #f1f5f9;">
                                <div style="width:45px; height:45px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--secondary-main); box-shadow: var(--shadow-small);">
                                    <i class="fas fa-bed"></i>
                                </div>
                                <div>
                                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight: 600;">Espaces de vie</div>
                                    <div style="font-weight:800; color: var(--primary-dark);">
                                        {{ $property->bedroom_count }} Chb - {{ $property->living_room_count }} Sal
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Cuisine -->
                            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:#f8fafc; border-radius:20px; border: 1px solid #f1f5f9;">
                                <div style="width:45px; height:45px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color: {{ $property->kitchen_count > 0 ? 'var(--secondary-main)' : '#cbd5e1' }}; box-shadow: var(--shadow-small);">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div>
                                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight: 600;">Cuisine Interne</div>
                                    <div style="font-weight:800; color: var(--primary-dark);">
                                        {{ $property->kitchen_count > 0 ? $property->kitchen_count . ' Disponible(s)' : 'Indisponible' }}
                                    </div>
                                </div>
                            </div>
                            <!-- Terrasse -->
                            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:#f8fafc; border-radius:20px; border: 1px solid #f1f5f9;">
                                <div style="width:45px; height:45px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color: {{ $property->has_terrace ? 'var(--secondary-main)' : '#cbd5e1' }}; box-shadow: var(--shadow-small);">
                                    <i class="fas fa-sun"></i>
                                </div>
                                <div>
                                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight: 600;">Terrasse</div>
                                    <div style="font-weight:800; color: var(--primary-dark);">{{ $property->has_terrace ? 'Disponible' : 'Indisponible' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Contact Sidebar -->
        <div class="sidebar-contact-wrapper" id="contact-form" style="height: fit-content;">
            <div style="background:var(--primary); border-radius:32px; padding:2rem; color:white; box-shadow: 0 30px 60px -15px rgba(11, 48, 55, 0.3);">
                <div style="text-align:center; margin-bottom:2rem;">
                    <h3 style="font-size:1.6rem; margin-bottom:0.8rem; color:white;">Réserver une visite</h3>
                    <p style="opacity:0.8; font-size:0.9rem; line-height:1.5;">Un agent <span style="font-weight: 800; color: white;"><i class="fas fa-bolt-lightning" style="color: var(--secondary-main); font-size: 0.9em;"></i> SPEED<span style="color: var(--secondary-main);">HOME</span></span> vous accompagnera gratuitement.</p>
                </div>

                @if(session('success'))
                    <div style="background: rgba(40, 98, 58, 0.2); border: 1px solid rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 16px; margin-bottom: 1.5rem; text-align: center; color: white;">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                        <span style="font-weight: 700;">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.store', $property) }}" method="POST">
                    @csrf
                    <div style="margin-bottom:1.2rem;">
                        <input type="text" name="student_name" required placeholder="Votre nom complet" 
                               style="width:100%; padding:1rem; border-radius:14px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.08); color:white; font-size:0.95rem; outline:none;">
                    </div>
                    <div style="margin-bottom:1.2rem;">
                        <input type="text" name="student_phone" required placeholder="Numéro WhatsApp (Ex: +229...)" 
                               style="width:100%; padding:1rem; border-radius:14px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.08); color:white; font-size:0.95rem; outline:none;">
                    </div>
                    <div style="margin-bottom:1.5rem;">
                        <textarea name="message" rows="3" placeholder="Questions particulières..." 
                                  style="width:100%; padding:1rem; border-radius:14px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.08); color:white; font-size:0.95rem; outline:none; resize:none; font-family:inherit;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary" style="width:100%; padding:1.2rem; font-size:1rem; background:var(--secondary); border:none; box-shadow: 0 10px 20px -5px rgba(40, 98, 58, 0.4); font-weight: 800; border-radius: 14px;">
                        <i class="fas fa-paper-plane"></i> ENVOYER LA DEMANDE
                    </button>
                    
                    <div style="margin-top:1.5rem; border-top:1px solid rgba(255,255,255,0.1); padding-top:1.2rem; text-align:center; font-size:0.8rem; opacity:0.7;">
                        <i class="fas fa-lock" style="margin-right:0.3rem;"></i> Vos données sont protégées
                    </div>
                </form>
            </div>
            
            <div style="margin-top:2rem; background:white; border-radius:24px; padding:2rem; display:flex; align-items:center; gap:1.5rem;">
                <div style="width:60px; height:60px; background:var(--secondary); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.5rem;">
                    <i class="fas fa-headset"></i>
                </div>
                <div>
                    <div style="font-size:0.8rem; color:var(--text-muted)">Besoin d'aide ?</div>
                    <div style="font-weight:700; color:var(--primary);">+229 90 00 00 00</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightboxModal" onclick="closeLightbox(event)">
    <span class="lightbox-close" onclick="closeLightbox(event)">&times;</span>
    
    <div style="position:relative; width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
        @if(count($allPhotos) > 1)
            <button class="nav-btn prev-btn" style="left: 0;" onclick="changeImage(-1, event)"><i class="fas fa-chevron-left"></i></button>
            <button class="nav-btn next-btn" style="right: 0;" onclick="changeImage(1, event)"><i class="fas fa-chevron-right"></i></button>
        @endif
        
        <img id="lightboxImage" src="" alt="Zoom Image" onclick="event.stopPropagation()">
    </div>
</div>

<script>
    let currentImageIndex = 0;
    const photos = {!! json_encode($property->photos->map(fn($p) => asset('storage/' . $p->path))) !!};
    const mainImg = document.getElementById('mainDisplayImage');
    const lightboxImg = document.getElementById('lightboxImage');
    const lightboxModal = document.getElementById('lightboxModal');
    const thumbItems = document.querySelectorAll('.thumb-item');
    let autoPlayInterval;

    function setActiveImage(index) {
        if (index < 0) index = photos.length - 1;
        if (index >= photos.length) index = 0;
        
        currentImageIndex = index;
        const newSrc = photos[currentImageIndex];
        
        // Update main image with fade effect
        mainImg.style.opacity = '0';
        setTimeout(() => {
            mainImg.src = newSrc;
            mainImg.style.opacity = '1';
            
            // Sync lightbox if open
            if (lightboxModal.style.display === 'flex') {
                lightboxImg.style.opacity = '0';
                setTimeout(() => {
                    lightboxImg.src = newSrc;
                    lightboxImg.style.opacity = '1';
                }, 100);
            }
        }, 150);

        // Update thumbnails
        thumbItems.forEach(item => item.classList.remove('active'));
        const activeThumb = document.querySelector(`.thumb-item[data-index="${index}"]`);
        if (activeThumb) {
            activeThumb.classList.add('active');
            // Use container scroll to prevent page jumping
            const container = document.getElementById('thumbTrack');
            if (container) {
                const scrollLeft = activeThumb.offsetLeft - (container.offsetWidth / 2) + (activeThumb.offsetWidth / 2);
                container.scrollTo({ left: scrollLeft, behavior: 'smooth' });
            }
        }
        
        resetAutoPlay();
    }

    function changeImage(step, event = null) {
        if (event) event.stopPropagation();
        setActiveImage(currentImageIndex + step);
    }

    function openLightbox() {
        lightboxImg.src = photos[currentImageIndex];
        lightboxModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        resetAutoPlay();
    }

    function closeLightbox(event) {
        if (event) event.stopPropagation();
        lightboxModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function startAutoPlay() {
        if (photos.length > 1) {
            autoPlayInterval = setInterval(() => {
                changeImage(1);
            }, 5000);
        }
    }

    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    }

    // Initialize Autoplay
    startAutoPlay();

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (lightboxModal.style.display === 'flex') {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') changeImage(-1);
            if (e.key === 'ArrowRight') changeImage(1);
        }
    });

</script>
@endsection
