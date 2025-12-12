<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Jobs\ProcessMessageJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        try {
            // 1. Validate Request
            $validated = $request->validate([
                'sender_id' => 'required|integer|exists:users,id',
                'message'   => 'required|string|max:5000',
            ]);

            // 2. Store message
            $message = Message::create([
                'sender_id' => $validated['sender_id'],
                'message'   => $validated['message'],
                'processed' => false,
                'meta'      => null,
            ]);


            // 3. Dispatch queue job (safe)
            ProcessMessageJob::dispatch($message->id);

            // 4. Return success response
            return response()->json([
                'success' => true,
                'message' => 'Message created successfully.',
                'data' => [
                    'id' => $message->id,
                ]
            ], 201);

        } catch (ValidationException $e) {
            // Handle invalid request data
            return response()->json([
                'success' => false,
                'error' => 'Validation failed.',
                'details' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            // Log unexpected error for debugging
            Log::error('Message store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Something went wrong while creating the message.',
            ], 500);
        }
    }
}
