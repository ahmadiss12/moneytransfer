<?php

namespace App\Http\Controllers\Agent;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentChatController extends Controller
{
    /**
     * Display the chat page for agents.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all messages between this agent and admin
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            return view('agent.chat.index', [
                'messages' => collect([]),
                'admin' => null,
            ]);
        }
        
        $messages = Message::where(function($query) use ($user, $admin) {
                $query->where('from_user_id', $user->id)
                      ->where('to_user_id', $admin->id);
            })
            ->orWhere(function($query) use ($user, $admin) {
                $query->where('from_user_id', $admin->id)
                      ->where('to_user_id', $user->id);
            })
            ->with(['fromUser', 'toUser'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Mark messages as read when agent views them
        Message::where('to_user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return view('agent.chat.index', compact('messages', 'admin'));
    }

    /**
     * Send a message to admin.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);
        
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Admin not found.'], 404);
            }
            return back()->withErrors(['message' => 'Admin not found.']);
        }
        
        $message = Message::create([
            'from_user_id' => $user->id,
            'to_user_id' => $admin->id,
            'message' => $validated['message'],
            'is_read' => false,
        ]);
        
        // Broadcast the message event (to all including sender)
        broadcast(new MessageSent($message));
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Message sent successfully.']);
        }
        
        return redirect()->route('agent.chat.index')->with('success', 'Message sent successfully.');
    }

    /**
     * Get messages via API (for polling).
     */
    public function getMessages(Request $request)
    {
        $user = Auth::user();
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            return response()->json(['messages' => []]);
        }
        
        $lastMessageId = $request->query('last_message_id', 0);
        
        $messages = Message::where(function($query) use ($user, $admin) {
                $query->where('from_user_id', $user->id)
                      ->where('to_user_id', $admin->id);
            })
            ->orWhere(function($query) use ($user, $admin) {
                $query->where('from_user_id', $admin->id)
                      ->where('to_user_id', $user->id);
            })
            ->where('id', '>', $lastMessageId)
            ->with(['fromUser', 'toUser'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Mark messages as read when agent views them
        Message::where('to_user_id', $user->id)
            ->where('is_read', false)
            ->where('id', '>', $lastMessageId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return response()->json([
            'messages' => $messages->map(function($message) use ($user) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'from_user_id' => $message->from_user_id,
                    'to_user_id' => $message->to_user_id,
                    'sender_name' => $message->from_user_id === $user->id 
                        ? $message->fromUser->first_name . ' ' . $message->fromUser->last_name 
                        : 'Admin',
                    'created_at' => $message->created_at->format('M d, Y H:i'),
                    'is_sent' => $message->from_user_id === $user->id,
                ];
            }),
        ]);
    }
}

