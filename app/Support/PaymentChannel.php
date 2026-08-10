<?php

namespace App\Support;

/**
 * The payment channels Xendit offers for Indonesia.
 *
 * The codes are Xendit's own and are sent verbatim in every request, so they
 * must not be renamed for readability. A channel listed here still has to be
 * activated on the Xendit account before it can be used.
 */
final class PaymentChannel
{
    public const INVOICE = 'invoice';
    public const VIRTUAL_ACCOUNT = 'virtual_account';
    public const EWALLET = 'ewallet';

    /** E-wallets that charge inside their own app and need the payer's phone number. */
    public const OVO = 'ID_OVO';

    /** JeniusPay identifies the payer by cashtag instead of phone number. */
    public const JENIUSPAY = 'ID_JENIUSPAY';

    private const LABELS = [
        self::INVOICE => 'Invoice (halaman pembayaran Xendit)',
        self::VIRTUAL_ACCOUNT => 'Virtual Account',
        self::EWALLET => 'E-Wallet',
    ];

    private const VIRTUAL_ACCOUNT_BANKS = [
        'BCA' => 'Bank Central Asia (BCA)',
        'BNI' => 'Bank Negara Indonesia (BNI)',
        'BRI' => 'Bank Rakyat Indonesia (BRI)',
        'MANDIRI' => 'Bank Mandiri',
        'PERMATA' => 'Bank Permata',
        'BJB' => 'Bank Jabar Banten (BJB)',
        'BSI' => 'Bank Syariah Indonesia (BSI)',
        'CIMB' => 'Bank CIMB Niaga',
        'SAHABAT_SAMPOERNA' => 'Bank Sahabat Sampoerna',
        'BNC' => 'Bank Neo Commerce (BNC)',
        'MUAMALAT' => 'Bank Muamalat',
    ];

    private const EWALLETS = [
        'ID_OVO' => 'OVO',
        'ID_DANA' => 'DANA',
        'ID_LINKAJA' => 'LinkAja',
        'ID_SHOPEEPAY' => 'ShopeePay',
        'ID_ASTRAPAY' => 'AstraPay',
        'ID_JENIUSPAY' => 'JeniusPay',
    ];

    public static function choices(): array
    {
        return self::LABELS;
    }

    public static function label(string $channel): string
    {
        return self::LABELS[$channel] ?? $channel;
    }

    public static function virtualAccountBanks(): array
    {
        return self::VIRTUAL_ACCOUNT_BANKS;
    }

    public static function ewallets(): array
    {
        return self::EWALLETS;
    }

    /** The human name behind a raw Xendit code, for tables and detail pages. */
    public static function channelCodeLabel(?string $channelCode): ?string
    {
        if ($channelCode === null) {
            return null;
        }

        return self::EWALLETS[$channelCode] ?? self::VIRTUAL_ACCOUNT_BANKS[$channelCode] ?? $channelCode;
    }
}
