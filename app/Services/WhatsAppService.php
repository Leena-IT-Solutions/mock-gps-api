<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $token;
    protected string $phoneNumberId;
    protected string $templateName;

    public function __construct()
    {
        $setting = AppSetting::current();
        $this->token = trim((string) ($setting->whatsapp_access_token ?: env('WHATSAPP_TOKEN', '')));
        $this->phoneNumberId = trim((string) ($setting->whatsapp_phone_number_id ?: env('WHATSAPP_PHONE_NUMBER_ID', '')));
        $this->templateName = trim((string) ($setting->whatsapp_otp_template ?: (env('WHATSAPP_OTP_TEMPLATE') ?: 'otp_turf_booking')));
    }

    /**
     * Normalize mobile number to 10 digits (for India DB lookup).
     */
    public static function normalizeMobile(string $mobile): string
    {
        $digits = preg_replace('/[^0-9]/', '', $mobile);
        if (strlen($digits) > 10 && str_starts_with($digits, '91')) {
            return substr($digits, -10);
        }

        return $digits;
    }

    /**
     * Send 6-digit OTP via Meta WhatsApp Business Cloud API.
     */
    public function sendOtp(string $mobile, string $otp, string $purpose = 'verification'): bool
    {
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);
        if (strlen($cleanMobile) === 10) {
            $cleanMobile = '91' . $cleanMobile;
        }

        if ($this->token === '' || $this->phoneNumberId === '') {
            Log::warning("WhatsApp credentials missing. OTP {$otp} not sent via WhatsApp to {$cleanMobile}.");
            return false;
        }

        $url = "https://graph.facebook.com/v20.0/{$this->phoneNumberId}/messages";

        try {
            // 1. Primary Attempt: Authentication Template with Copy-Code Button & Body parameter
            foreach (['en', 'en_US', 'en_GB', 'hi'] as $lang) {
                $authButtonResponse = Http::withToken($this->token)
                    ->timeout(10)
                    ->post($url, [
                        'messaging_product' => 'whatsapp',
                        'to' => $cleanMobile,
                        'type' => 'template',
                        'template' => [
                            'name' => $this->templateName,
                            'language' => [
                                'code' => $lang,
                            ],
                            'components' => [
                                [
                                    'type' => 'body',
                                    'parameters' => [
                                        [
                                            'type' => 'text',
                                            'text' => (string) $otp,
                                        ],
                                    ],
                                ],
                                [
                                    'type' => 'button',
                                    'sub_type' => 'url',
                                    'index' => '0',
                                    'parameters' => [
                                        [
                                            'type' => 'text',
                                            'text' => (string) $otp,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ]);

                if ($authButtonResponse->successful()) {
                    Log::info("WhatsApp Authentication Button OTP template '{$this->templateName}' ({$lang}) sent to {$cleanMobile}.");
                    return true;
                }
            }

            // 2. Secondary Attempt: Standard Body Parameter Template (without button parameters)
            foreach (['en', 'en_US', 'en_GB', 'hi'] as $lang) {
                $templateResponse = Http::withToken($this->token)
                    ->timeout(10)
                    ->post($url, [
                        'messaging_product' => 'whatsapp',
                        'to' => $cleanMobile,
                        'type' => 'template',
                        'template' => [
                            'name' => $this->templateName,
                            'language' => [
                                'code' => $lang,
                            ],
                            'components' => [
                                [
                                    'type' => 'body',
                                    'parameters' => [
                                        [
                                            'type' => 'text',
                                            'text' => (string) $otp,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ]);

                if ($templateResponse->successful()) {
                    Log::info("WhatsApp OTP template '{$this->templateName}' ({$lang}) sent to {$cleanMobile}.");
                    return true;
                }
            }

            // 3. Tertiary Attempt: Direct freeform text message
            $messageText = "Your Mock GPS Pro OTP code for {$purpose} is: *{$otp}*. It is valid for 10 minutes. Do not share this code.";
            $textResponse = Http::withToken($this->token)
                ->timeout(10)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $cleanMobile,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $messageText,
                    ],
                ]);

            if ($textResponse->successful()) {
                Log::info("WhatsApp text OTP {$otp} sent to {$cleanMobile}.");
                return true;
            }

            Log::error("WhatsApp API all attempts failed for {$cleanMobile}. Last response: " . $textResponse->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('WhatsApp API Exception: ' . $e->getMessage());
            return false;
        }
    }
}
