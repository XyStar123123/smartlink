<?php

class Nav {
    public static function isActive($currentTitle, $targetPages) {
        $activeStyle = 'bg-white/5 text-amber-500 border border-white/10';
        $nonActiveStyle = 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent';

        if (is_array($targetPages)) {
            return in_array($currentTitle, $targetPages) ? $activeStyle : $nonActiveStyle;
        }
        
        return ($currentTitle == $targetPages) ? $activeStyle : $nonActiveStyle;
    }

    public static function fontStyle($currentTitle, $targetPages) {
        if (is_array($targetPages)) {
            return in_array($currentTitle, $targetPages) ? 'font-bold' : 'font-medium';
        }
        return ($currentTitle == $targetPages) ? 'font-bold' : 'font-medium';
    }
}