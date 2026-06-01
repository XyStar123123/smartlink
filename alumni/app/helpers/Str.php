<?php

class Str {
    public static function shorten($text, $limit = 40) {
        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . '...';
        }
        return $text;
    }

    public static function linkify($text) {
        $pattern = '/(https?|ftp):\/\/[^\s$.?#].[^\s]*/i';
        
        $replacement = '<a href="$0" target="_blank" rel="noopener noreferrer" class="text-amber-500 font-semibold underline underline-offset-2 hover:text-amber-600 break-all">$0</a>';
        
        return preg_replace($pattern, $replacement, $text);
    }

    public static function mail($email, $jobName) {
        $cleanEmail = str_replace('mailto:', '', $email);
        
        $subject = "Lamaran Kerja: " . $jobName . " - [Via SmartLink]";
        
        return "https://mail.google.com/mail/?view=cm&fs=1&to=" . urlencode($cleanEmail) . "&su=" . urlencode($subject);
    }

}