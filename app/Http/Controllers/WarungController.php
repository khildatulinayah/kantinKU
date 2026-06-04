<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warung;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WarungController extends Controller
{
    public function index()
    {
        $warungs = Warung::with('user', 'menus')
            ->orderBy('name')
            ->get();

        return view('warungs.index', compact('warungs'));
    }

    public function create()
    {
        return view('warungs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'warung_name' => 'required|string|max:255',
            'warung_description' => 'nullable|string',
            'penjual_name' => 'required|string|max:255',
            'penjual_email' => 'required|email|max:255|unique:users,email',
            'penjual_password' => 'required|string|min:8',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Create penjual user
        $penjual = User::create([
            'name' => $request->penjual_name,
            'email' => $request->penjual_email,
            'password' => Hash::make($request->penjual_password),
            'role' => 'penjual',
        ]);

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = time() . '_logo_' . $logo->getClientOriginalExtension();
            $logo->move(public_path('images/warungs'), $logoName);
            $logoPath = $logoName;
        }

        // Handle banner upload
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $banner = $request->file('banner');
            $bannerName = time() . '_banner_' . $banner->getClientOriginalExtension();
            $banner->move(public_path('images/warungs'), $bannerName);
            $bannerPath = $bannerName;
        }

        // Create warung
        $warung = Warung::create([
            'user_id' => $penjual->id,
            'name' => $request->warung_name,
            'slug' => Warung::generateSlug($request->warung_name),
            'description' => $request->warung_description,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'is_active' => true,
        ]);

        return redirect()->route('warungs.index')
            ->with('success', 'Warung dan akun penjual berhasil dibuat!');
    }

    public function edit(Warung $warung)
    {
        $warung->load('user');
        return view('warungs.edit', compact('warung'));
    }

    public function update(Request $request, Warung $warung)
    {
        $request->validate([
            'warung_name' => 'required|string|max:255',
            'warung_description' => 'nullable|string',
            'penjual_name' => 'required|string|max:255',
            'penjual_email' => 'required|email|max:255|unique:users,email,' . $warung->user_id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Update penjual user
        $warung->user->update([
            'name' => $request->penjual_name,
            'email' => $request->penjual_email,
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($warung->logo && file_exists(public_path('images/warungs/' . $warung->logo))) {
                unlink(public_path('images/warungs/' . $warung->logo));
            }

            $logo = $request->file('logo');
            $logoName = time() . '_logo_' . $logo->getClientOriginalExtension();
            $logo->move(public_path('images/warungs'), $logoName);
            $warung->logo = $logoName;
        }

        // Handle banner upload
        if ($request->hasFile('banner')) {
            if ($warung->banner && file_exists(public_path('images/warungs/' . $warung->banner))) {
                unlink(public_path('images/warungs/' . $warung->banner));
            }

            $banner = $request->file('banner');
            $bannerName = time() . '_banner_' . $banner->getClientOriginalExtension();
            $banner->move(public_path('images/warungs'), $bannerName);
            $warung->banner = $bannerName;
        }

        $warung->update([
            'name' => $request->warung_name,
            'description' => $request->warung_description,
            'logo' => $warung->logo,
            'banner' => $warung->banner,
        ]);

        return redirect()->route('warungs.index')
            ->with('success', 'Warung berhasil diperbarui!');
    }

    public function destroy(Warung $warung)
    {
        // Delete images
        if ($warung->logo && file_exists(public_path('images/warungs/' . $warung->logo))) {
            unlink(public_path('images/warungs/' . $warung->logo));
        }
        if ($warung->banner && file_exists(public_path('images/warungs/' . $warung->banner))) {
            unlink(public_path('images/warungs/' . $warung->banner));
        }

        // Delete warung (user will be deleted due to cascade)
        $warung->delete();

        return redirect()->route('warungs.index')
            ->with('success', 'Warung berhasil dihapus!');
    }

    public function toggleStatus(Warung $warung)
    {
        $warung->is_active = !$warung->is_active;
        $warung->save();

        $status = $warung->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('warungs.index')
            ->with('success', "Warung berhasil {$status}!");
    }

    // For siswa to browse warungs
    public function browse()
    {
        $warungs = Warung::with(['menus.category' => function($query) {
                $query->where('is_available', true);
            }])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('warungs.browse', compact('warungs'));
    }

    // Show warung detail with menus
    public function show(Warung $warung)
    {
        $warung->load(['menus.category', 'menus.variants' => function($query) {
            $query->where('is_available', true);
        }]);
        
        // Filter only available menus for siswa
        if (Auth::user() && Auth::user()->isSiswa()) {
            $warung->setRelation('menus', $warung->menus->where('is_available', true));
        }
        
        return view('warungs.show', compact('warung'));
    }
}
