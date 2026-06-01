<?php

class Str {
    public static function shorten($text, $limit = 40) {
        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . '...';
        }
        return $text;
    }

    public static function linkify($text) {
        // This regex looks for strings starting with http, https, or ftp
        $pattern = '/(https?|ftp):\/\/[^\s$.?#].[^\s]*/i';
        
        // Replacement template: $0 represents the full matched URL
        $replacement = '<a href="$0" target="_blank" rel="noopener noreferrer" class="text-amber-500 font-semibold underline underline-offset-2 hover:text-amber-600 break-all">$0</a>';
        
        return preg_replace($pattern, $replacement, $text);
    }
}