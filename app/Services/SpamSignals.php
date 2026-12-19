<?php

namespace App\Services;

use App\Models\IpBlocklistEntry;

class SpamSignals
{
    private const DISPOSABLE_EMAIL_DOMAINS = [
        '10minutemail.com', '10minutemail.net', 'guerrillamail.com', 'guerrillamail.net',
        'guerrillamailblock.com', 'sharklasers.com', 'pokemail.net', 'spam4.me',
        'mailinator.com', 'mailinator.net', 'mailinator2.com', 'mailinator.org',
        'tempinbox.com', 'tempmail.com', 'temp-mail.org', 'temp-mail.io', 'tmpmail.org',
        'getairmail.com', 'fakeinbox.com', 'dispostable.com', 'maildrop.cc',
        'yopmail.com', 'yopmail.net', 'yopmail.fr', 'trashmail.com', 'trashmail.net',
        'trbvm.com', 'mt2009.com', 'mintemail.com', 'spamgourmet.com', 'fakemail.net',
        'emailondeck.com', 'mohmal.com', 'tempr.email', 'throwawaymail.com',
        'mvrht.com', 'mvrht.net', 'inboxbear.com', 'fexbox.org', 'spambox.us',
        'getnada.com', 'nadan.de', 'inboxalias.com', 'mailcatch.com', 'maileater.com',
        'mailtemp.info', 'mailnesia.com', 'mailnator.com', 'spam.la', 'spambog.com',
    ];

    private const SPAM_NAME_PATTERNS = [
        '/^\s*$/',
        '/^[a-z]{20,}$/i',
        '/(seo|backlink|loan|crypto|nft|onlyfans|escort|viagra|cialis)/i',
        '/https?:\/\//i',
    ];

    private const SPAM_SUBJECT_PATTERNS = [
        '/\b(seo|backlinks?|guest post(?:ing)?|link building|digital marketing|web design|content writing|article writing|lead generation|bulk email|email marketing|email list)\b/i',
        '/\b(crypto|bitcoin|forex|investment|loan offer|casino|lottery|viagra|cialis|escort|onlyfans|replica watch|online pharmacy)\b/i',
        '/\b(work from home|make money|earn money|passive income|click here|buy now|limited time offer|order now)\b/i',
        '/\b(rank(?:ing)? (?:higher|first|on google)|first page (?:of )?google|google ranking)\b/i',
        '/https?:\/\/|www\./i',
    ];

    private const SPAM_MESSAGE_PATTERNS = [
        '/\b(buy|cheap|free|click|earn|investment|loan|crypto)\b.*\b(now|today|here)\b/i',
        '/https?:\/\/[^\s]+\s+https?:\/\/[^\s]+/i',
        '/[一-鿿぀-ヿ]{30,}/u',
        '/<script|<iframe|javascript:/i',
        '/\b(seo services?|backlinks?|guest post(?:ing)?|link building|article writing|content writing|digital marketing|social media marketing|lead generation|bulk email|email list|rank(?:ing)? (?:higher|first)|first page of google)\b/i',
        '/\b(crypto investment|investment opportunity|forex trading|loan offer|casino|lottery|viagra|cialis|escort|onlyfans|replica watch|online pharmacy|work from home|make money online|earn money|passive income|click here|buy now|limited time offer|order now)\b/i',
        '/\b(price list|reseller|cheap prices?|best prices?)\b.*\b(seo|backlinks?|articles?|writing|website|marketing|services?)\b/is',
        '/\b(write|writing|guest post)\b.*\b(for your (website|blog|site)|on your (website|blog|site)|to your (website|blog|site))\b/is',
    ];

    public static function isDisposableEmail(?string $email): bool
    {
        if (! $email) {
            return false;
        }
        $parts = explode('@', strtolower(trim($email)), 2);
        if (count($parts) !== 2) {
            return false;
        }

        return in_array($parts[1], self::DISPOSABLE_EMAIL_DOMAINS, true);
    }

    public static function nameLooksSpammy(?string $name): bool
    {
        if (! $name) {
            return true;
        }
        foreach (self::SPAM_NAME_PATTERNS as $p) {
            if (preg_match($p, $name)) {
                return true;
            }
        }

        return false;
    }

    public static function subjectLooksSpammy(?string $subject): bool
    {
        if (! $subject) {
            return false;
        }
        foreach (self::SPAM_SUBJECT_PATTERNS as $p) {
            if (preg_match($p, $subject)) {
                return true;
            }
        }

        return false;
    }

    public static function messageLooksSpammy(?string $message): bool
    {
        if (! $message) {
            return false;
        }
        $hits = 0;
        foreach (self::SPAM_MESSAGE_PATTERNS as $p) {
            if (preg_match($p, $message)) {
                $hits++;
            }
        }

        return $hits >= 1;
    }

    public static function recordStrikeAndMaybeBlock(string $ip, string $reason, int $threshold = 5, int $blockMinutes = 60): void
    {
        IpBlocklistEntry::recordStrike($ip, $reason, $threshold, $blockMinutes);
    }
}
