<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Détails du produit
            </h2>
            <div>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-list"></i> Retour à la liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="row">
                        <!-- Image -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}" 
                                             alt="{{ $product->name }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 300px;">
                                    @else
                                        <div class="alert alert-info">
                                            Aucune image disponible
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Détails -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <h3 class="card-title">{{ $product->name }}</h3>
                                    <hr>
                                    
                                    <div class="mb-4">
                                        <h5 class="text-primary">Prix : {{ number_format($product->price, 2, ',', ' ') }} €</h5>
                                    </div>

                                    <div class="mb-4">
                                        <h6>Description :</h6>
                                        <p class="card-text">
                                            @if($product->details)
                                                {{ $product->details }}
                                            @else
                                                <span class="text-muted">Aucune description fournie</span>
                                            @endif
                                        </p>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-plus"></i> Créé le : 
                                                {{ $product->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-edit"></i> Modifié le : 
                                                {{ $product->updated_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-4">
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.')">
                                        <i class="fas fa-trash"></i> Supprimer le produit
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>