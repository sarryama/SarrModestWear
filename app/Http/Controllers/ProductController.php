<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Constructeur - Applique le middleware d'authentification
     */
    public function __construct()
    {
        // Appliquer le middleware d'authentification à toutes les méthodes
        //$this->middleware('auth');
    }

    /**
     * Afficher la liste des produits.
     */
    public function index()
    {
        // Récupérer les produits de l'utilisateur connecté avec pagination
        $products = Auth::user()->products()->orderBy('created_at', 'desc')->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Enregistrer un nouveau produit.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_path'] = $path;
        }

        // Ajouter l'ID de l'utilisateur connecté
        $validated['user_id'] = Auth::id();

        // Créer le produit
        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Afficher un produit spécifique.
     */
    public function show(Product $product)
    {
        // Vérifier que l'utilisateur est autorisé à voir ce produit
        if (Auth::id() !== $product->user_id) {
            abort(403, 'Accès non autorisé.');
        }
        
        return view('products.show', compact('product'));
    }

    /**
     * Afficher le formulaire d'édition.
     */
    public function edit(Product $product)
    {
        // Vérifier que l'utilisateur est autorisé à modifier ce produit
        if (Auth::id() !== $product->user_id) {
            abort(403, 'Accès non autorisé.');
        }
        
        return view('products.edit', compact('product'));
    }

    /**
     * Mettre à jour un produit.
     */
    public function update(Request $request, Product $product)
    {
        // Vérifier que l'utilisateur est autorisé à modifier ce produit
        if (Auth::id() !== $product->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }
            
            // Stocker la nouvelle image
            $path = $request->file('image')->store('products', 'public');
            $validated['image_path'] = $path;
        } else {
            // Garder l'image existante si aucune nouvelle image n'est fournie
            $validated['image_path'] = $product->image_path;
        }

        // Mettre à jour le produit
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Supprimer un produit.
     */
    public function destroy(Product $product)
    {
        // Vérifier que l'utilisateur est autorisé à supprimer ce produit
        if (Auth::id() !== $product->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        // Supprimer l'image associée
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        // Supprimer le produit
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}