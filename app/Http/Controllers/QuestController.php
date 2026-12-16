<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Quest;
use App\Models\QuestProgress;
use Illuminate\Http\Request;

class QuestController extends Controller
{
    public function index()
    {
        if (!session()->has('member_id') && !session('admin_logged_in') && !session('is_guest')) {
            return redirect()->route('login');
        }

        // Hitung otomatis berapa pemain yang sedang mengajukan (pending) atau mengerjakan (approved) tiap quest
        $quests = Quest::where('status', 'active')
            ->withCount(['progress as active_players_count' => function ($query) {
                $query->whereNull('completed_at');
            }])
            ->get();

        $activeProgress = collect();
        if (session()->has('member_ign')) {
            $activeProgress = QuestProgress::whereNull('completed_at')
                ->where('ign', session('member_ign'))
                ->with('quest')
                ->get();
        }

        return view('quests.index', compact('quests', 'activeProgress'));
    }

    public function startQuest(Request $request, Quest $quest)
    {
        if (!session()->has('member_ign')) {
            return redirect()->route('login')->with('error', 'Silakan login atau buat akun member terlebih dahulu untuk mengambil quest!');
        }

        // Cek apakah akun member masih terdaftar di database (jika baru saja dihapus Super Admin)
        if (!Member::where('id', session('member_id'))->exists()) {
            $request->session()->forget(['member_id', 'member_ign', 'admin_logged_in']);
            return redirect()->route('login')->with('error', 'Akun kamu sudah tidak terdaftar di guild.');
        }

        $ign = session('member_ign');

        // 1. Cek apakah member sudah mengambil quest ini
        $existing = QuestProgress::where('quest_id', $quest->id)
            ->where('ign', $ign)
            ->whereNull('completed_at')
            ->first();

        if ($existing) {
            return back()->with('error', 'Kamu sudah mengajukan atau sedang mengerjakan quest ini!');
        }

        // 2. Cek apakah kuota pemain sudah penuh (maksimal sesuai max_players)
        $currentPlayers = QuestProgress::where('quest_id', $quest->id)
            ->whereNull('completed_at')
            ->count();

        $maxPlayers = $quest->max_players ?? 1;

        if ($currentPlayers >= $maxPlayers) {
            return back()->with('error', 'Maaf, kuota pemain untuk quest ini sudah penuh (' . $currentPlayers . '/' . $maxPlayers . ')!');
        }

        QuestProgress::create([
            'quest_id' => $quest->id,
            'ign' => $ign,
            'status' => 'pending',
            'started_at' => now()
        ]);

        return back()->with('success', 'Pengajuan quest terkirim! Menunggu persetujuan Admin.');
    }

    public function requestComplete(Request $request, QuestProgress $progress)
    {
        if (!session()->has('member_ign') || $progress->ign !== session('member_ign')) {
            return back()->with('error', 'Akses ditolak!');
        }

        // Cek apakah akun member masih terdaftar di database
        if (!Member::where('id', session('member_id'))->exists()) {
            $request->session()->forget(['member_id', 'member_ign', 'admin_logged_in']);
            return redirect()->route('login')->with('error', 'Akun kamu sudah tidak terdaftar di guild.');
        }

        // Cegah penyelesaian jika belum disetujui admin
        if ($progress->status !== 'approved') {
            return back()->with('error', 'Quest ini belum disetujui oleh Admin!');
        }

        $progress->update([
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Quest selesai! Waktu penyelesaian telah tercatat.');
    }
}
