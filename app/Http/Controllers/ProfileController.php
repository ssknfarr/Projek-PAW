<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Halaman profil
    public function show()
    {
        return view('pages.profile', ['me' => Auth::user()]);
    }

    // Update profil
    public function update(Request $request)
    {
        $me = Auth::user();
        $me->update([
            'full_name'    => trim($request->get('full_name', '')),
            'phone_number' => trim($request->get('phone_number', '')),
            'city'         => trim($request->get('city', '')),
            'address'      => trim($request->get('address', '')),
        ]);
        return redirect()->route('profile')
            ->with('flash', ['msg' => 'Profil berhasil diperbarui.', 'type' => 'success']);
    }

    // Halaman daftar alamat
    public function addresses()
    {
        $me   = Auth::user();
        $list = Address::where('user_id', $me->user_id)
                       ->orderByDesc('is_primary')->orderBy('address_id')->get();
        return view('pages.addresses', compact('me', 'list'));
    }

    // Tambah alamat
    public function addressStore(Request $request)
    {
        $uid = Auth::id();
        $request->validate([
            'recipient'    => 'required|string',
            'full_address' => 'required|string',
        ], [
            'recipient.required'    => 'Nama penerima wajib diisi.',
            'full_address.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $primary = $request->has('is_primary') ? 1 : 0;
        if (Address::where('user_id', $uid)->count() === 0) $primary = 1;
        if ($primary) Address::where('user_id', $uid)->update(['is_primary' => 0]);

        Address::create([
            'user_id'      => $uid,
            'label'        => $request->get('label', 'Rumah'),
            'recipient'    => trim($request->recipient),
            'phone'        => trim($request->get('phone', '')),
            'full_address' => trim($request->full_address),
            'city'         => trim($request->get('city', '')),
            'is_primary'   => $primary,
        ]);
        return redirect()->route('addresses')
            ->with('flash', ['msg' => 'Alamat baru ditambahkan.', 'type' => 'success']);
    }

    // Jadikan utama
    public function addressPrimary($id)
    {
        $uid = Auth::id();
        Address::where('user_id', $uid)->update(['is_primary' => 0]);
        Address::where('address_id', $id)->where('user_id', $uid)->update(['is_primary' => 1]);
        return redirect()->route('addresses')
            ->with('flash', ['msg' => 'Alamat utama diperbarui.', 'type' => 'success']);
    }

    // Hapus alamat
    public function addressDelete($id)
    {
        Address::where('address_id', $id)->where('user_id', Auth::id())->delete();
        return redirect()->route('addresses')
            ->with('flash', ['msg' => 'Alamat dihapus.', 'type' => 'info']);
    }
}