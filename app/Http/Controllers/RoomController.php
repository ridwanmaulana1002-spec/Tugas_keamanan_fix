<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Penting untuk menangani error validasi

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) // Tambahkan Request $request
    {
        $page = $request->input('page', 1);
        $entries = $request->input('entries', 10);
        $search = $request->input('search');

        // Eager load relasi 'category' untuk menghindari N+1 problem
        $rooms = Room::with('category')
            ->when($search, function ($query) use ($search) {
                return $query->where('nameroom', 'like', '%' . $search . '%'); // Gunakan 'nameroom'
            })
            ->paginate($entries);

        // Menghitung indeks awal untuk penomoran tabel
        $i = ($rooms->currentPage() - 1) * $rooms->perPage();

        return view('rooms.index', compact('rooms', 'i'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('rooms.create', compact('categories')); // PERBAIKAN: Mengarahkan ke rooms.create
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'CategoryID' => 'required|exists:categories,id', // Perbaikan: 'CategoryID' dan validasi exists
                'nameroom' => 'required|string|max:255',        // Perbaikan: 'nameroom'
                'Deskripsi' => 'nullable|string',               // Perbaikan: 'Deskripsi' dan nullable
                'kondisi' => 'required|in:baik,rusak,perbaikan', // Perbaikan: 'kondisi' dan validasi enum
                'status' => 'required|boolean',
            ]);

            $room = new Room([
                'CategoryID' => $request->CategoryID, // Perbaikan: 'CategoryID'
                'nameroom' => $request->nameroom,    // Perbaikan: 'nameroom'
                'Deskripsi' => $request->Deskripsi,  // Perbaikan: 'Deskripsi'
                'kondisi' => $request->kondisi,
                'status' => $request->status,
            ]);
            $room->save();

            return redirect()->route('rooms.index')
                ->with('success', 'Ruangan ' . $room->nameroom . ' berhasil ditambahkan!'); // Perbaikan pesan
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $th) {
            return back()->with('error', 'Terjadi kesalahan: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room) // Gunakan $room (singular)
    {
        // Jika Anda ingin menampilkan detail ruangan, implementasikan di sini
        return view('rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room) // Gunakan $room (singular)
    {
        $categories = Category::all();
        return view('rooms.edit', compact('room', 'categories')); // PERBAIKAN: Mengarahkan ke rooms.edit dan kirim $room
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room) 
    {
        try {
            $request->validate([
                'CategoryID' => 'required|exists:categories,id',
                'nameroom' => 'required|string|max:255',
                'Deskripsi' => 'nullable|string',
                'kondisi' => 'required|in:baik,rusak,perbaikan',
                'status' => 'required|boolean'
            ]);

            $room->update([
                'CategoryID' => $request->CategoryID,
                'nameroom' => $request->nameroom,
                'Deskripsi' => $request->Deskripsi,
                'kondisi' => $request->kondisi,
                'status' => $request->status,
            ]);

            return redirect()->route('rooms.index')
                ->with('success', 'Ruangan ' . $room->nameroom . ' berhasil diperbarui!'); 
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $th) {
            return back()->with('error', 'Terjadi kesalahan: ' . $th->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room) 
    {
        try {
            $roomName = $room->nameroom;
            $room->delete();
            return redirect()->route('rooms.index') 
                ->with('success', 'Ruangan ' . $roomName . ' berhasil dihapus!'); 
        } catch (\Throwable $th) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus ruangan: ' . $th->getMessage());
        }
    }
}
