<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SongRequest;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function songRequest(Request $request)
    {
        $request->validate([
            'user_name'   => 'required|string',
            'email'       => 'required|email',
            'age_range'   => 'required|string',
            'pet_name'    => 'required|string',
            'story_tone'  => 'required|string',
            'story_length' => 'required|string',
            'visibility'  => 'required|in:public,private',
        ]);

        $price = $request->visibility === 'public' ? 7.99 : 11.99;

        $amount = $price * 100;


        $songRequest = SongRequest::create([
            'user_id' => auth()->id(),
            'user_name'      => $request->user_name,
            'email'          => $request->email,
            'age_range'      => $request->age_range,
            'pet_name'       => $request->pet_name,
            'story_tone'     => $request->story_tone,
            'story_length'   => $request->story_length,
            'visibility'     => $request->visibility,
            'payment_status' => 'unpaid',
        ]);


        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount' => $amount, // in cents
            'currency' => 'usd',
            'metadata' => [
                'song_request_id' => $songRequest->id,
            ],
        ]);

        $songRequest->update([
            'stripe_payment_intent_id' => $intent->id,
        ]);

        return response()->json([
            'client_secret' => $intent->client_secret,
            'song_request_id' => $songRequest->id,
            'price' => $price,
        ]);
    }
}
