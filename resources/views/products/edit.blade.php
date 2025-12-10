<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-edit me-2"></i>Modifier le produit
            </h2>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h4 class="mb-0">
                                <i class="fas fa-pencil-alt me-2"></i>
                                Modification du produit : <span class="text-primary">{{ $product->name }}</span>
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" 
                                  action="{{ route('products.update', $product) }}" 
                                  enctype="multipart/form-data"
                                  class="needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="row g-4">
                                    <!-- Colonne gauche -->
                                    <div class="col-lg-6">
                                        <!-- Nom du produit -->
                                        <div class="mb-4">
                                            <label for="name" class="form-label fw-bold">
                                                <i class="fas fa-tag me-2"></i>Nom du produit *
                                            </label>
                                            <input type="text" 
                                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name', $product->name) }}" 
                                                   placeholder="Ex: T-shirt en coton" 
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                                </div>
                                            @enderror
                                            <div class="form-text">Nom descriptif de votre produit</div>
                                        </div>

                                        <!-- Prix -->
                                        <div class="mb-4">
                                            <label for="price" class="form-label fw-bold">
                                                <i class="fas fa-euro-sign me-2"></i>Prix (€) *
                                            </label>
                                            <div class="input-group input-group-lg">
                                                <input type="number" 
                                                       step="0.01" 
                                                       min="0" 
                                                       class="form-control @error('price') is-invalid @enderror" 
                                                       id="price" 
                                                       name="price" 
                                                       value="{{ old('price', $product->price) }}" 
                                                       placeholder="0.00" 
                                                       required>
                                                <span class="input-group-text">€</span>
                                                @error('price')
                                                    <div class="invalid-feedback">
                                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="form-text">Prix unitaire en euros</div>
                                        </div>

                                        <!-- Image -->
                                        <div class="mb-4">
                                            <label for="image" class="form-label fw-bold">
                                                <i class="fas fa-image me-2"></i>Image du produit
                                                <small class="text-muted ms-2">(JPG, PNG - max 2MB)</small>
                                            </label>
                                            <input type="file" 
                                                   class="form-control @error('image') is-invalid @enderror" 
                                                   id="image" 
                                                   name="image"
                                                   accept="image/jpeg, image/png">
                                            @error('image')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                                </div>
                                            @enderror
                                            
                                            <!-- Image actuelle -->
                                            @if($product->image_path)
                                                <div class="mt-3 p-3 border rounded bg-light">
                                                    <p class="mb-2"><strong>Image actuelle :</strong></p>
                                                    <div class="text-center">
                                                        <img src="{{ asset('storage/' . $product->image_path) }}" 
                                                             alt="{{ $product->name }}" 
                                                             class="img-thumbnail"
                                                             style="max-width: 250px; max-height: 200px;">
                                                        <p class="mt-2 text-muted small">
                                                            <i class="fas fa-info-circle me-1"></i>
                                                            Laissez vide pour conserver cette image
                                                        </p>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert alert-warning mt-2">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    Ce produit n'a pas d'image actuellement
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Colonne droite -->
                                    <div class="col-lg-6">
                                        <!-- Détails -->
                                        <div class="mb-4">
                                            <label for="details" class="form-label fw-bold">
                                                <i class="fas fa-align-left me-2"></i>Description détaillée
                                            </label>
                                            <textarea class="form-control @error('details') is-invalid @enderror" 
                                                      id="details" 
                                                      name="details" 
                                                      rows="12"
                                                      placeholder="Décrivez votre produit en détail...">{{ old('details', $product->details) }}</textarea>
                                            @error('details')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                                </div>
                                            @enderror
                                            <div class="form-text">
                                                Caractères: <span id="charCount">{{ strlen(old('details', $product->details)) }}</span>/1000
                                            </div>
                                        </div>

                                        <!-- Informations produit -->
                                        <div class="card border-info mb-4">
                                            <div class="card-header bg-info text-white">
                                                <i class="fas fa-info-circle me-2"></i> Informations produit
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="mb-2">
                                                        <i class="fas fa-hashtag me-2 text-primary"></i>
                                                        <strong>ID :</strong> #{{ $product->id }}
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-calendar-plus me-2 text-primary"></i>
                                                        <strong>Créé le :</strong> {{ $product->created_at->format('d/m/Y H:i') }}
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-calendar-edit me-2 text-primary"></i>
                                                        <strong>Modifié le :</strong> {{ $product->updated_at->format('d/m/Y H:i') }}
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-user me-2 text-primary"></i>
                                                        <strong>Propriétaire :</strong> {{ Auth::user()->name }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <a href="{{ route('products.show', $product) }}" 
                                                   class="btn btn-outline-info">
                                                    <i class="fas fa-eye me-1"></i> Voir le produit
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger ms-2"
                                                        onclick="confirmDelete()">
                                                    <i class="fas fa-trash me-1"></i> Supprimer
                                                </button>
                                            </div>
                                            <div>
                                                <button type="reset" class="btn btn-secondary me-2">
                                                    <i class="fas fa-undo me-1"></i> Réinitialiser
                                                </button>
                                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                                    <i class="fas fa-save me-1"></i> Mettre à jour
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Formulaire de suppression caché -->
                            <form id="deleteForm" 
                                  action="{{ route('products.destroy', $product) }}" 
                                  method="POST" 
                                  class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .card {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .card-header {
            border-bottom: 2px solid rgba(0,0,0,0.1);
        }
        
        .form-control-lg {
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .input-group-lg > .form-control,
        .input-group-lg > .input-group-text {
            border-radius: 10px;
        }
        
        .img-thumbnail {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            transition: transform 0.3s;
        }
        
        .img-thumbnail:hover {
            transform: scale(1.05);
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
            border-radius: 10px;
        }
        
        .btn-lg {
            border-radius: 10px;
            padding: 10px 30px;
        }
        
        .alert-warning {
            border-radius: 10px;
            border-left: 5px solid #ffc107;
        }
        
        .border-info {
            border-radius: 10px;
        }
        
        .list-unstyled li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .list-unstyled li:last-child {
            border-bottom: none;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Compteur de caractères pour la description
            const detailsTextarea = document.getElementById('details');
            const charCount = document.getElementById('charCount');
            
            detailsTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
                
                // Changer la couleur si on approche de la limite
                if (this.value.length > 900) {
                    charCount.classList.add('text-danger');
                    charCount.classList.remove('text-muted');
                } else {
                    charCount.classList.remove('text-danger');
                    charCount.classList.add('text-muted');
                }
            });
            
            // Validation Bootstrap
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
            
            // Prévisualisation de l'image
            const imageInput = document.getElementById('image');
            const currentImage = document.querySelector('.img-thumbnail');
            
            imageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Créer un message de prévisualisation
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'mt-3 p-3 border rounded bg-light';
                        previewContainer.innerHTML = `
                            <p class="mb-2"><strong>Nouvelle image :</strong></p>
                            <div class="text-center">
                                <img src="${e.target.result}" 
                                     class="img-thumbnail" 
                                     style="max-width: 250px; max-height: 200px;">
                                <p class="mt-2 text-success small">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Nouvelle image sélectionnée
                                </p>
                            </div>
                        `;
                        
                        // Remplacer l'ancienne prévisualisation
                        const oldPreview = document.querySelector('.mt-3.p-3.border.rounded.bg-light');
                        if (oldPreview) {
                            oldPreview.replaceWith(previewContainer);
                        } else {
                            imageInput.parentNode.appendChild(previewContainer);
                        }
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
        
        function confirmDelete() {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.')) {
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
    @endpush
</x-app-layout>