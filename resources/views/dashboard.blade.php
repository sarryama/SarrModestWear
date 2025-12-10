<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card text-white bg-primary">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Produits</h5>
                                    <p class="card-text display-4">{{ auth()->user()->products()->count() }}</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-light">Voir tous</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Bienvenue, {{ Auth::user()->name }} !</h5>
                                    <p class="card-text">
                                        Gérer vos produits facilement avec notre système CRUD.
                                        Ajoutez, modifiez ou supprimez vos produits en quelques clics.
                                    </p>
                                    <div class="mt-4">
                                        <a href="{{ route('products.create') }}" class="btn btn-success">
                                            <i class="fas fa-plus"></i> Ajouter un produit
                                        </a>
                                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                                            <i class="fas fa-list"></i> Voir mes produits
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>