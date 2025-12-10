<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🏪 SarrModestWear - Produits
            </h2>
            <div>
                <a href="{{ route('products.create') }}" class="btn btn-success btn-lg shadow">
                    <i class="fas fa-plus-circle me-2"></i> Nouveau Produit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="container-fluid">
            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2">Total Produits</h6>
                                    <h2 class="card-title mb-0">{{ $products->total() }}</h2>
                                </div>
                                <i class="fas fa-boxes fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2">Valeur Totale</h6>
                                    <h2 class="card-title mb-0">
                                        {{ number_format($products->sum('price') * 655, 0, ',', ' ') }} FCFA
                                    </h2>
                                </div>
                                <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2">Prix Moyen</h6>
                                    <h2 class="card-title mb-0">
                                        {{ $products->count() > 0 ? number_format($products->avg('price') * 655, 0, ',', ' ') . ' FCFA' : '0 FCFA' }}
                                    </h2>
                                </div>
                                <i class="fas fa-chart-line fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2">Page</h6>
                                    <h2 class="card-title mb-0">
                                        {{ $products->currentPage() }}/{{ $products->lastPage() }}
                                    </h2>
                                </div>
                                <i class="fas fa-file-alt fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- En-tête de filtre style Alibaba -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 me-3">
                                    <strong>{{ $products->total() }}</strong> Produits
                                </h5>
                                <div class="vr mx-3"></div>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-secondary active" id="allProducts">
                                        Tous
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="withImage">
                                        Avec Image
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="recentProducts">
                                        Récents
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-3">
                                <div class="input-group" style="max-width: 300px;">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0" 
                                           id="searchInput" 
                                           placeholder="Rechercher des produits...">
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-sort me-2"></i>Trier par
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" data-sort="newest">Nouveautés</a></li>
                                        <li><a class="dropdown-item" href="#" data-sort="price_asc">Prix: Bas-Haut</a></li>
                                        <li><a class="dropdown-item" href="#" data-sort="price_desc">Prix: Haut-Bas</a></li>
                                        <li><a class="dropdown-item" href="#" data-sort="name_asc">Nom A-Z</a></li>
                                        <li><a class="dropdown-item" href="#" data-sort="name_desc">Nom Z-A</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($products->isEmpty())
                <!-- État vide amélioré -->
                <div class="text-center py-8">
                    <div class="empty-store">
                        <div class="empty-icon mb-4">
                            <i class="fas fa-store-alt fa-5x text-muted"></i>
                        </div>
                        <h3 class="text-muted mb-3">Votre boutique est vide</h3>
                        <p class="text-muted mb-4">Commencez à ajouter des produits pour les vendre</p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg px-5 shadow">
                            <i class="fas fa-plus-circle me-2"></i> Ajouter le premier produit
                        </a>
                    </div>
                </div>
            @else
                <!-- Vue Grille style Alibaba (affichage par défaut) -->
                <div class="row g-4" id="productsGrid">
                    @foreach($products as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6 product-item" 
                             data-name="{{ strtolower($product->name) }}"
                             data-details="{{ strtolower($product->details) }}"
                             data-price="{{ $product->price * 655 }}"
                             data-date="{{ $product->created_at->timestamp }}"
                             data-date-display="{{ $product->created_at->format('Y-m-d') }}">
                            <div class="card product-card h-100 shadow-sm border-hover">
                                <!-- Badge Nouveau -->
                                @if($product->created_at->diffInDays() < 7)
                                    <div class="product-badge new">
                                        <span class="badge bg-danger">NOUVEAU</span>
                                    </div>
                                @endif
                                
                                <!-- Image du produit -->
                                <div class="product-image-wrapper">
                                    <a href="{{ route('products.show', $product) }}">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" 
                                                 alt="{{ $product->name }}"
                                                 class="card-img-top product-image">
                                        @else
                                            <div class="product-image-placeholder">
                                                <i class="fas fa-box-open fa-4x text-muted"></i>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="product-actions">
                                        <button class="btn btn-sm btn-light quick-view" 
                                                data-product-id="{{ $product->id }}"
                                                title="Voir rapide">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light add-to-favorites" 
                                                title="Favoris">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Corps de la carte -->
                                <div class="card-body p-3">
                                    <!-- Catégorie (optionnel) -->
                                    <div class="product-category mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-tags me-1"></i> Produit
                                        </small>
                                    </div>
                                    
                                    <!-- Nom du produit -->
                                    <h5 class="product-title mb-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ Str::limit($product->name, 50) }}
                                        </a>
                                    </h5>
                                    
                                    <!-- Note (simulée) -->
                                    <div class="product-rating mb-2">
                                        <span class="text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </span>
                                        <small class="text-muted ms-1">(12)</small>
                                    </div>
                                    
                                    <!-- Prix en FCFA -->
                                    <div class="product-price mb-3">
                                        <h4 class="text-primary fw-bold mb-0">
                                            {{ number_format($product->price * 655, 0, ',', ' ') }} FCFA
                                        </h4>
                                        <small class="text-muted">
                                            (≈ {{ number_format($product->price, 2, ',', ' ') }} €)
                                        </small>
                                    </div>
                                    
                                    <!-- Description courte -->
                                    <div class="product-description mb-3">
                                        <p class="text-muted small mb-0">
                                            {{ Str::limit($product->details, 100) ?: 'Aucune description disponible' }}
                                        </p>
                                    </div>
                                    
                                    <!-- Métriques avec date formatée -->
                                    <div class="product-metrics d-flex justify-content-between text-muted small mb-3">
                                        <div>
                                            <i class="fas fa-eye me-1"></i>
                                            <span>156 vues</span>
                                        </div>
                                        <div>
                                            <i class="fas fa-shopping-cart me-1"></i>
                                            <span>8 commandes</span>
                                        </div>
                                        <div>
                                            <i class="fas fa-calendar me-1"></i>
                                            <span>{{ $product->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer avec actions -->
                                <div class="card-footer bg-white border-top pt-3 pb-3">
                                    <div class="d-grid gap-2">
                                        <div class="btn-group w-100" role="group">
                                            <a href="{{ route('products.show', $product) }}" 
                                               class="btn btn-outline-primary flex-fill">
                                                <i class="fas fa-eye me-1"></i> Voir
                                            </a>
                                            <a href="{{ route('products.edit', $product) }}" 
                                               class="btn btn-outline-warning flex-fill">
                                                <i class="fas fa-edit me-1"></i> Modifier
                                            </a>
                                            <button class="btn btn-outline-danger flex-fill"
                                                    onclick="confirmDelete({{ $product->id }})">
                                                <i class="fas fa-trash me-1"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $product->id }}" 
                                              action="{{ route('products.destroy', $product) }}" 
                                              method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination style Alibaba -->
                <div class="d-flex justify-content-center mt-5">
                    <nav aria-label="Page navigation">
                        <ul class="pagination shadow-sm">
                            <!-- Premier -->
                            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->url(1) }}">
                                    <i class="fas fa-angle-double-left"></i>
                                </a>
                            </li>
                            
                            <!-- Précédent -->
                            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->previousPageUrl() }}">
                                    <i class="fas fa-angle-left"></i>
                                </a>
                            </li>
                            
                            <!-- Numéros de page -->
                            @foreach(range(1, $products->lastPage()) as $page)
                                @if($page == $products->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @elseif($page >= $products->currentPage() - 2 && $page <= $products->currentPage() + 2)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                            
                            <!-- Suivant -->
                            <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->nextPageUrl() }}">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            </li>
                            
                            <!-- Dernier -->
                            <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $products->url($products->lastPage()) }}">
                                    <i class="fas fa-angle-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!-- Info pagination -->
                <div class="text-center text-muted mt-3">
                    <p class="mb-0">
                        Affichage <strong>{{ $products->firstItem() }}-{{ $products->lastItem() }}</strong> 
                        de <strong>{{ $products->total() }}</strong> produits
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Quick View -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Contenu chargé via JavaScript -->
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Styles Alibaba-like */
        .product-card {
            border-radius: 12px;
            border: 1px solid #eaeaea;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
            border-color: #d0d0d0;
        }
        
        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            background: #f8f9fa;
            height: 250px;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 15px;
            transition: transform 0.5s ease;
        }
        
        .product-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }
        
        .product-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .product-card:hover .product-actions {
            opacity: 1;
        }
        
        .product-title {
            font-size: 1.1rem;
            line-height: 1.4;
            min-height: 50px;
        }
        
        .product-title a:hover {
            color: #0d6efd !important;
        }
        
        .product-price {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .product-rating {
            color: #ffc107;
        }
        
        .product-metrics {
            border-top: 1px solid #eee;
            padding-top: 10px;
            font-size: 0.85rem;
        }
        
        .card-footer {
            border-top: 1px solid #eee !important;
        }
        
        .btn-group .btn {
            padding: 8px 12px;
            border-radius: 6px !important;
        }
        
        .page-link {
            border-radius: 6px !important;
            margin: 0 3px;
            border: 1px solid #dee2e6;
        }
        
        .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        
        .empty-store {
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .empty-icon {
            opacity: 0.5;
        }
        
        .border-hover {
            border: 2px solid transparent;
        }
        
        .product-card:hover .border-hover {
            border-color: #0d6efd;
        }
        
        @media (max-width: 768px) {
            .product-image-wrapper {
                height: 200px;
            }
            
            .product-title {
                font-size: 1rem;
                min-height: auto;
            }
            
            .btn-group .btn {
                padding: 6px 8px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 576px) {
            .product-image-wrapper {
                height: 180px;
            }
            
            .col-md-6 {
                padding-left: 8px;
                padding-right: 8px;
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filtres
            const allProductsBtn = document.getElementById('allProducts');
            const withImageBtn = document.getElementById('withImage');
            const recentProductsBtn = document.getElementById('recentProducts');
            const productItems = document.querySelectorAll('.product-item');
            
            allProductsBtn.addEventListener('click', function() {
                setActiveFilter(this);
                showAllProducts();
            });
            
            withImageBtn.addEventListener('click', function() {
                setActiveFilter(this);
                filterProductsWithImage();
            });
            
            recentProductsBtn.addEventListener('click', function() {
                setActiveFilter(this);
                filterRecentProducts();
            });
            
            function setActiveFilter(button) {
                document.querySelectorAll('#allProducts, #withImage, #recentProducts').forEach(btn => {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
            }
            
            function showAllProducts() {
                productItems.forEach(item => {
                    item.style.display = 'block';
                });
            }
            
            function filterProductsWithImage() {
                productItems.forEach(item => {
                    const hasImage = item.querySelector('.product-image').src.includes('storage/');
                    item.style.display = hasImage ? 'block' : 'none';
                });
            }
            
            function filterRecentProducts() {
                const oneWeekAgo = Date.now() - (7 * 24 * 60 * 60 * 1000);
                productItems.forEach(item => {
                    const productDate = parseInt(item.dataset.date) * 1000;
                    item.style.display = productDate > oneWeekAgo ? 'block' : 'none';
                });
            }
            
            // Recherche en temps réel
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                productItems.forEach(item => {
                    const productName = item.dataset.name;
                    const productDetails = item.dataset.details;
                    
                    if (productName.includes(searchTerm) || productDetails.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
            
            // Tri des produits
            const sortLinks = document.querySelectorAll('[data-sort]');
            sortLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const sortType = this.dataset.sort;
                    sortProducts(sortType);
                });
            });
            
            function sortProducts(sortType) {
                const container = document.getElementById('productsGrid');
                const items = Array.from(productItems);
                
                items.sort((a, b) => {
                    switch(sortType) {
                        case 'price_asc':
                            return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                        case 'price_desc':
                            return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                        case 'name_asc':
                            return a.dataset.name.localeCompare(b.dataset.name);
                        case 'name_desc':
                            return b.dataset.name.localeCompare(a.dataset.name);
                        case 'newest':
                        default:
                            return parseInt(b.dataset.date) - parseInt(a.dataset.date);
                    }
                });
                
                // Réorganiser les éléments dans le DOM
                items.forEach(item => {
                    container.appendChild(item);
                });
            }
            
            // Quick View
            const quickViewButtons = document.querySelectorAll('.quick-view');
            const quickViewModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
            
            quickViewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    loadQuickView(productId);
                });
            });
            
            function loadQuickView(productId) {
                // Simuler un chargement (en vrai, tu ferais une requête AJAX)
                const modalContent = `
                    <div class="modal-header">
                        <h5 class="modal-title">Détails rapide</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Chargement des détails du produit...</p>
                    </div>
                `;
                document.querySelector('#quickViewModal .modal-content').innerHTML = modalContent;
                quickViewModal.show();
                
                // Après 1 seconde, montrer les infos
                setTimeout(() => {
                    const realContent = `
                        <div class="modal-header">
                            <h5 class="modal-title">Produit #${productId}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Cette fonctionnalité nécessiterait une requête AJAX pour charger les détails complets.</p>
                            <a href="/products/${productId}" class="btn btn-primary">
                                Voir la fiche complète
                            </a>
                        </div>
                    `;
                    document.querySelector('#quickViewModal .modal-content').innerHTML = realContent;
                }, 1000);
            }
            
            // Favoris
            const favoriteButtons = document.querySelectorAll('.add-to-favorites');
            favoriteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas', 'text-danger');
                        this.title = 'Retirer des favoris';
                    } else {
                        icon.classList.remove('fas', 'text-danger');
                        icon.classList.add('far');
                        this.title = 'Ajouter aux favoris';
                    }
                });
            });
        });
        
        function confirmDelete(productId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.')) {
                document.getElementById(`delete-form-${productId}`).submit();
            }
        }
    </script>
    @endpush
</x-app-layout>