<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Quest;
use App\Models\QuestProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function isAdminLoggedIn(): bool
    {
        return session('admin_logged_in', false) === true;
    }

    private function requireAdmin(Request $request)
    {
        if ($this->isAdminLoggedIn()) {
            return null;
        }

        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    public function loginForm(Request $request)
    {
        if ($this->isAdminLoggedIn()) {
            return redirect()->route('admin.dashboard');
        }

        if (session()->has('member_id')) {
            return redirect()->route('quests.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:100',
        ]);

        // 1. Cek apakah yang login adalah Admin
        $adminUser = env('ADMIN_USER', 'admin');
        $adminPassword = env('ADMIN_PASSWORD', 'secret');

        if ($validated['username'] === $adminUser && $validated['password'] === $adminPassword) {
            $request->session()->regenerate();
            $request->session()->forget(['member_id', 'member_ign', 'is_guest']);
            $request->session()->put('admin_logged_in', true);
            return redirect()->route('admin.dashboard')->with('success', 'Login admin berhasil.');
        }

                // 2. Cek apakah yang login adalah Member Guild
        $member = Member::where('ign', $validated['username'])->first();
        if ($member && Hash::check($validated['password'], $member->password)) {
            $request->session()->regenerate();
            $request->session()->forget(['admin_logged_in', 'is_guest']);
            $request->session()->put('member_id', $member->id);
            $request->session()->put('member_ign', $member->ign);

            // Jika role member adalah admin, arahkan ke Dashboard Admin
            if ($member->role === 'admin') {
                $request->session()->put('admin_logged_in', true);
                return redirect()->route('admin.dashboard')->with('success', 'Login sebagai Admin (' . $member->ign . ') berhasil.');
            }

            return redirect()->route('quests.index')->with('success', 'Selamat datang kembali, ' . $member->ign . '!');
        }

        return back()->withErrors(['username' => 'IGN / Username atau password salah.'])->withInput();
    }

    public function registerMember(Request $request)
    {
        $validated = $request->validate([
            'ign' => 'required|string|min:2|max:50|unique:members,ign',
            'password' => 'required|string|min:4|max:100|confirmed',
        ], [
            'ign.unique' => 'IGN ini sudah terdaftar! Silakan login atau pakai IGN lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Mencegah member memakai username admin
        if (strtolower($validated['ign']) === strtolower(env('ADMIN_USER', 'admin'))) {
            return back()->withErrors(['ign' => 'Username ini tidak dapat digunakan.'])->withInput();
        }

        $member = Member::create([
            'ign' => $validated['ign'],
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();
        $request->session()->forget(['admin_logged_in', 'is_guest']);
        $request->session()->put('member_id', $member->id);
        $request->session()->put('member_ign', $member->ign);

        return redirect()->route('quests.index')->with('success', 'Akun berhasil dibuat! Selamat berpetualang, ' . $member->ign . '!');
    }

    public function enterAsGuest(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'member_id', 'member_ign']);
        $request->session()->put('is_guest', true);
        return redirect()->route('quests.index');
    }

    public function memberLogout(Request $request)
    {
        $request->session()->forget(['member_id', 'member_ign', 'is_guest']);
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

        public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'member_id', 'member_ign']);
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }


        public function dashboard(Request $request)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $quests = Quest::withCount('progress')->get();
        $members = Member::orderByDesc('role')->orderBy('ign')->get();
        $totalPlayers = $members->count() ?: QuestProgress::distinct('ign')->count('ign');
        $totalProgress = QuestProgress::count();
        
        return view('admin.dashboard', compact('quests', 'members', 'totalPlayers', 'totalProgress'));
    }


    public function createQuest(Request $request)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        return view('admin.create-quest');
    }

    public function storeQuest(Request $request)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $validated = $request->validate([
            'title' => 'required|string|max:100|min:5',
            'description' => 'required|string|max:1000|min:10',
            'reward' => 'nullable|string|max:200',
            'max_players' => 'required|integer|min:1|max:4',
            'status' => 'required|in:active,inactive'
        ]);

        Quest::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Quest berhasil ditambahkan!');
    }

    public function editQuest(Request $request, Quest $quest)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        return view('admin.edit-quest', compact('quest'));
    }

    public function updateQuest(Request $request, Quest $quest)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $validated = $request->validate([
            'title' => 'required|string|max:100|min:5',
            'description' => 'required|string|max:1000|min:10',
            'reward' => 'nullable|string|max:200',
            'max_players' => 'required|integer|min:1|max:4',
            'status' => 'required|in:active,inactive'
        ]);


        $quest->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Quest berhasil diupdate!');
    }

    public function deleteQuest(Request $request, Quest $quest)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $quest->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Quest berhasil dihapus!');
    }

    public function questProgress(Request $request, Quest $quest)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $progress = $quest->progress()->get();
        return view('admin.quest-progress', compact('quest', 'progress'));
    }

    public function completeProgress(Request $request, Quest $quest, QuestProgress $progress)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        if ($progress->quest_id !== $quest->id) {
            abort(404);
        }

        $quest->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Quest dan record progress berhasil dihapus. Misi selesai oleh satu orang.');
    }

        public function toggleMemberRole(Request $request, Member $member)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        $member->update([
            'role' => $member->role === 'admin' ? 'member' : 'admin',
        ]);

        $statusText = $member->role === 'admin' ? 'Admin' : 'Member';
        return back()->with('success', 'Role ' . $member->ign . ' berhasil diubah menjadi ' . $statusText . '!');
    }
        public function approveProgress(Request $request, Quest $quest, QuestProgress $progress)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        if ($progress->quest_id !== $quest->id) {
            abort(404);
        }

        $progress->update([
            'status' => 'approved',
            'started_at' => now(), // Reset waktu mulai saat resmi disetujui
        ]);

        return back()->with('success', 'Pengajuan quest untuk ' . $progress->ign . ' telah disetujui!');
    }

    public function rejectProgress(Request $request, Quest $quest, QuestProgress $progress)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        if ($progress->quest_id !== $quest->id) {
            abort(404);
        }

        $ign = $progress->ign;
        $progress->delete();

        return back()->with('success', 'Pengajuan quest dari ' . $ign . ' telah ditolak (QS Mingguan belum terpenuhi).');
    }

        public function deleteMember(Request $request, Member $member)
    {
        if ($response = $this->requireAdmin($request)) {
            return $response;
        }

        // Pastikan hanya Super Admin (akun ENV, bukan member yang diangkat jadi admin) yang bisa menghapus akun
        if (session()->has('member_id')) {
            return back()->with('error', 'Hanya Super Admin yang memiliki hak untuk menghapus akun member.');
        }

        $ign = $member->ign;

        // Hapus progress quest yang masih aktif/pending milik member tersebut agar slot kuota kembali terbuka
        QuestProgress::where('ign', $ign)
            ->whereNull('completed_at')
            ->delete();

        $member->delete();

        return back()->with('success', 'Akun member ' . $ign . ' berhasil dihapus dari guild.');
    }


}
