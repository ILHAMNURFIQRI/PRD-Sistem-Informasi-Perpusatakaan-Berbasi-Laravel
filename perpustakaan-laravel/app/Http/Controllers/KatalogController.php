<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Services\GroqService;

class KatalogController extends Controller
{
    /**
     * Display a listing of books for all users (read-only catalog)
     */
    public function index(Request $request)
    {
        $query = Buku::with('kategori');
        
        // Filter by category if provided
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }
        
        // Order by newest first
        $bukus = $query->orderBy('created_at', 'desc')->paginate(12);
        $kategoris = Kategori::all();
        
        return view('katalog.index', compact('bukus', 'kategoris'));
    }
    
    /**
     * Display the specified book detail
     */
    public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('katalog.show', compact('buku'));
    }

    /**
     * Ask AI about a specific book
     */
    public function askAI(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $buku = Buku::findOrFail($id);
        
        $groqService = new GroqService();
        $result = $groqService->askAboutBook(
            $buku->judul,
            $buku->penulis,
            $request->question
        );

        return response()->json($result);
    }
}

