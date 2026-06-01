<?php

class Nav {
    public static function isActive($currentTitle, $targetPages) {
        if (is_array($targetPages)) {
            return in_array($currentTitle, $targetPages) ? 'bg-amber-500/10 text-amber-500' : 'text-slate-400 hover:text-white hover:bg-white/5';
        }
        
        return ($currentTitle == $targetPages) ? 'bg-amber-500/10 text-amber-500' : 'text-slate-400 hover:text-white hover:bg-white/5';
    }

    public static function fontStyle($currentTitle, $targetPages) {
        if (is_array($targetPages)) {
            return in_array($currentTitle, $targetPages) ? 'font-bold' : 'font-medium';
        }
        return ($currentTitle == $targetPages) ? 'font-bold' : 'font-medium';
    }
}