<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
     public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:open,pending,closed'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $query = Ticket::query()->with('user')->latest();

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['user_id'])) {
            $query->where('user_id', $validated['user_id']);
        }

        return $query->paginate(20);
    }
}
