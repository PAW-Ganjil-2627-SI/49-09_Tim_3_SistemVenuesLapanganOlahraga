<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        // 1. Fitur Pencarian (Nama, Kode Member, No Telepon, Email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_member', 'like', "%{$search}%")
                ->orWhere('kode_member', 'like', "%{$search}%")
                ->orWhere('nomor_telephone_member', 'like', "%{$search}%")
                ->orWhere('email_member', 'like', "%{$search}%");
            });
        }

        // 2. Filter Level Member
        if ($request->filled('level_member')) {
            $query->where('level_member', $request->level_member);
        }

        // 3. Filter Status Keanggotaan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->get();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $members]);
        }

        return view('members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_member'            => 'required|unique:members,kode_member',
            'nama_member'            => 'required',
            'nomor_telephone_member' => 'required',
            'email_member'           => 'nullable|email',
            'level_member'           => 'required|in:Basic,Gold,VIP',
            'status'                 => 'required|in:Aktif,Suspend,Expired',
        ]);

        $member = Member::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $member], 201);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan');
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama_member'            => 'required',
            'nomor_telephone_member' => 'required',
            'email_member'           => 'nullable|email',
            'level_member'           => 'required|in:Basic,Gold,VIP',
            'status'                 => 'required|in:Aktif,Suspend,Expired',
        ]);

        $member->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $member]);
        }

        return redirect()->route('members.index')->with('success', 'Data member berhasil diperbarui');
    }

    public function destroy(Request $request, Member $member)
    {
        $member->delete();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Member berhasil dihapus']);
        }

        return redirect()->route('members.index')->with('success', 'Member berhasil dihapus');
    }
}