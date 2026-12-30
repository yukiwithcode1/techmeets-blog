<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Support;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class SupportController extends Controller
{
    private const AMOUNT = 500; // 応援の金額(円)

    // 「応援する」を押したとき:会計伝票を作って、Stripe の画面へ送る
    public function create(Post $post)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'allowed_payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => ['name' => '「' . $post->title . '」の書き手を応援'],
                    'unit_amount' => self::AMOUNT,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            // だれが・どの記事を応援したかを、Stripe に預けておく
            'metadata' => ['post_id' => $post->id, 'user_id' => auth()->id()],
            'success_url' => route('supports.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('posts.show', $post->id),
        ]);

        return redirect($session->url);
    }

    // 支払いから戻ってきたとき:Stripe に結果を聞いて、履歴を残す
    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $session = Session::retrieve($request->query('session_id'));

        if ($session->payment_status !== 'paid') {
            return redirect('/posts')->with('error', '決済が完了していません');
        }

        // 同じ session_id なら二重に保存しない
        $support = Support::firstOrCreate(
            ['stripe_session_id' => $session->id],
            [
                'user_id' => $session->metadata->user_id,
                'post_id' => $session->metadata->post_id,
                'amount' => $session->amount_total,
            ]
        );

        return view('supports.success', ['support' => $support]);
    }
}
