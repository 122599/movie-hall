<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function create(Request $request, Movie $movie)
    {
        return view('bookings.create', compact('movie'));
    }

    public function store(Request $request, Movie $movie)
    {
        $request->validate([
            'seats_booked' => 'required|integer|min:1|max:' . $movie->available_seats,
            'phone_number' => 'required|string|min:9|max:20',
        ]);

        $phoneData = $this->processPhoneNumber($request->phone_number);

        if (!$phoneData['is_kenyan']) {
            return back()->with('error', 'Only Kenyan M-Pesa numbers are supported (07xx, 011x, 2547..., etc.)');
        }

        $totalAmount = $movie->ticket_price * $request->seats_booked;

        $booking = Booking::create([
            'user_id'      => auth()->id(),
            'movie_id'     => $movie->id,
            'seats_booked' => $request->seats_booked,
            'total_amount' => $totalAmount,
            'phone_number' => $phoneData['formatted'], // Always 2547...
            'status'       => 'Initiated',
        ]);

        $paymentResult = $this->initiateMpesaPayment($booking);

        if ($paymentResult['success']) {
            return redirect()->route('bookings.show', $booking)
                ->with('success', 'Payment request sent! Check your phone and enter your M-Pesa PIN.');
        }

        $booking->delete();
        return back()->with('error', 'Payment failed: ' . ($paymentResult['message'] ?? 'Please try again'));
    }

    private function processPhoneNumber($input)
    {
        $phone = preg_replace('/[^0-9+]/', '', $input);
        if (str_starts_with($phone, '+')) {
            $phone = substr($phone, 1);
        }

        if (
            preg_match('/^254(7|1)\d{8}$/', $phone) ||
            preg_match('/^0(7|1)\d{8}$/', $phone) ||
            preg_match('/^(7|1)\d{8}$/', $phone)
        ) {
            if (str_starts_with($phone, '0')) {
                $phone = '254' . substr($phone, 1);
            } elseif (!str_starts_with($phone, '254')) {
                $phone = '254' . $phone;
            }

            return ['is_kenyan' => true, 'formatted' => $phone];
        }

        return ['is_kenyan' => false, 'formatted' => $phone];
    }

    // ──────────────────────── M-PESA REAL PRODUCTION CODE ────────────────────────
    private function getMpesaAccessToken()
    {
        try {
            $response = Http::withBasicAuth(
                config('mpesa.consumer_key'),
                config('mpesa.consumer_secret')
            )
            ->timeout(30)
            ->get(config('mpesa.oauth_url'));

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error('M-Pesa Token Failed', [
                'status' => $response->status(),
                'body'   => $response->body()
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('M-Pesa Token Exception: ' . $e->getMessage());
            return null;
        }
    }

    private function generatePassword()
    {
        $timestamp = now()->format('YmdHis');
        return base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);
    }

    private function initiateMpesaPayment(Booking $booking)
    {
        Log::info('Initiating M-Pesa STK Push', [
            'booking_id' => $booking->id,
            'phone'      => $booking->phone_number,
            'amount'     => $booking->total_amount
        ]);

        $token = $this->getMpesaAccessToken();
        if (!$token) {
            return ['success' => false, 'message' => 'M-Pesa service temporarily unavailable'];
        }

        $timestamp = now()->format('YmdHis');
        $payload = [
            'BusinessShortCode' => config('mpesa.shortcode'),
            'Password'          => $this->generatePassword(),
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            'Amount'            => (int) $booking->total_amount,
            'PartyA'            => $booking->phone_number,
            'PartyB'            => config('mpesa.shortcode'),
            'PhoneNumber'       => $booking->phone_number,
            'CallBackURL'       => config('mpesa.callback_url'),
            'AccountReference'  => 'MOVIE' . $booking->id,
            'TransactionDesc'   => 'Movie Ticket Payment',
        ];

        try {
            $response = Http::withToken($token)
                ->timeout(30)
                ->post(config('mpesa.stk_push_url'), $payload);

            $result = $response->json();

            Log::info('M-Pesa STK Response', [
                'status' => $response->status(),
                'response' => $result
            ]);

            if (isset($result['ResponseCode']) && $result['ResponseCode'] === '0') {
                $booking->update([
                    'checkout_request_id' => $result['CheckoutRequestID'],
                    'status'              => 'Processing'
                ]);
                return ['success' => true];
            }

            return [
                'success' => false,
                'message' => $result['CustomerMessage'] ?? 'Request failed. Try again.'
            ];
        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Network error. Try again.'];
        }
    }

    // ──────────────────────── CALLBACK & OTHER METHODS ────────────────────────
    public function mpesaCallback(Request $request)
    {
        $data = $request->all();
        Log::info('M-Pesa Callback', $data);

        $checkoutId = $data['Body']['stkCallback']['CheckoutRequestID'] ?? null;
        $resultCode = $data['Body']['stkCallback']['ResultCode'] ?? null;

        $booking = Booking::where('checkout_request_id', $checkoutId)->first();

        if (!$booking) {
            Log::warning('Booking not found', ['checkout_id' => $checkoutId]);
            return response()->json(['status' => 'not_found']);
        }

        if ($resultCode == 0) {
            $receipt = $data['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'] ?? 'N/A';
            $booking->update([
                'status' => 'Paid',
                'mpesa_receipt_number' => $receipt
            ]);
            $booking->movie->decrement('available_seats', $booking->seats_booked);
            Log::info('Payment SUCCESS', ['booking_id' => $booking->id, 'receipt' => $receipt]);
        } else {
            $booking->update(['status' => 'Failed']);
            Log::warning('Payment FAILED', ['booking_id' => $booking->id, 'code' => $resultCode]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) abort(403);
        return view('bookings.show', compact('booking'));
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()->with('movie')->latest()->get();
        return view('bookings.index', compact('bookings'));
    }
}