<?php

class Flasher {
    public static function setFlash($pesan, $tipe) {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'tipe' => $tipe
        ];
    }

    public static function flash() {
        if (isset($_SESSION['flash'])) {
            $pesan = $_SESSION['flash']['pesan'];
            $tipe = $_SESSION['flash']['tipe'];

            switch ($tipe) {
                case 'success':
                    $style = 'bg-emerald-50 border-emerald-200 text-emerald-800';
                    $icon = 'check-circle';
                    $accent = 'bg-emerald-500';
                    break;
                case 'danger':
                    $style = 'bg-rose-50 border-rose-200 text-rose-800';
                    $icon = 'x-circle';
                    $accent = 'bg-rose-500';
                    break;
                default:
                    $style = 'bg-blue-50 border-blue-200 text-blue-800';
                    $icon = 'info';
                    $accent = 'bg-blue-500';
            }

            echo '
            <div id="flash-msg" class="fixed top-5 right-5 z-[9999] animate-in fade-in slide-in-from-right-10 duration-300">
                <div class="flex items-center p-4 pr-12 min-w-[300px] ' . $style . ' border-2 rounded-3xl shadow-2xl backdrop-blur-sm">
                    <div class="' . $accent . ' p-2 rounded-2xl mr-4 text-white shadow-lg">
                        <i data-lucide="' . $icon . '" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest font-black opacity-50">' . $tipe . '</p>
                        <p class="font-bold text-sm">' . $pesan . '</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="absolute top-4 right-4 opacity-50 hover:opacity-100 transition">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>';

            unset($_SESSION['flash']);
        }
    }
}