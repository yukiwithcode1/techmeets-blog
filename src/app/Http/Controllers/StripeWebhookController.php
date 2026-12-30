<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    // Stripe からのお知らせを受け取る
    public function handle(Request $request)
    {
        $secret = config('services.stripe.webhook_secret');

        // 合言葉がまだ設定されていないときは、受け取らない
        if (! $secret) {
            Log::error('STRIPE_WEBHOOK_SECRET が設定されていません');
            return response('Webhook secret is not set', 500);
        }

        // 本物の Stripe から来たお知らせか確かめる(署名検証)
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                $secret
            );
        } catch (SignatureVerificationException|UnexpectedValueException $e) {
            return response('Invalid signature', 400);
        }

        // 支払いが終わったお知らせなら、決済 ID をログに残す
        if ($event->type === 'payment_intent.succeeded') {
            Log::info('決済完了: ' . $event->data->object->id);
        }

        return response('OK', 200);
    }
}
