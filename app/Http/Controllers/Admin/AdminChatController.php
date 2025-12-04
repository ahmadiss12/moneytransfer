<?php

namespace App\Http\Controllers\Admin;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminChatController extends Controller
{
    /**
     * Display notifications/messages from agents.
     */
    public function notifications()
    {
        $admin = Auth::user();
        
        // Get all agents who have sent messages to admin or received messages from admin
        $agentIds = Message::where(function($query) use ($admin) {
                $query->where('to_user_id', $admin->id)
                      ->orWhere('from_user_id', $admin->id);
            })
            ->get()
            ->map(function($message) use ($admin) {
                return $message->from_user_id === $admin->id ? $message->to_user_id : $message->from_user_id;
            })
            ->unique()
            ->filter(function($userId) {
                $user = User::find($userId);
                return $user && $user->role === 'agent';
            });
        
        $agentsWithMessages = User::where('role', 'agent')
            ->whereIn('id', $agentIds)
            ->get()
            ->map(function($agent) use ($admin) {
                $agent->unread_count = Message::where('from_user_id', $agent->id)
                    ->where('to_user_id', $admin->id)
                    ->where('is_read', false)
                    ->count();
                $agent->last_message = Message::where(function($query) use ($agent, $admin) {
                        $query->where('from_user_id', $agent->id)
                              ->where('to_user_id', $admin->id);
                    })
                    ->orWhere(function($query) use ($agent, $admin) {
                        $query->where('from_user_id', $admin->id)
                              ->where('to_user_id', $agent->id);
                    })
                    ->latest()
                    ->first();
                return $agent;
            })
            ->sortByDesc(function($agent) {
                return $agent->last_message ? $agent->last_message->created_at : now()->subYears(10);
            })
            ->values();
        
        return view('admin.chat.notifications', compact('agentsWithMessages'));
    }

    /**
     * Display chat with a specific agent.
     */
    public function show(Request $request, $encryptedAgentId)
    {
        // Decrypt the agent ID from URL
        try {
            $agentId = decryptId($encryptedAgentId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Log URL tampering attempt
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted agent ID', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted agent ID access attempt', [
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $admin = Auth::user();
        $agent = User::where('role', 'agent')->findOrFail($agentId);
        
        // Get all messages between admin and this agent
        $messages = Message::where(function($query) use ($admin, $agent) {
                $query->where('from_user_id', $admin->id)
                      ->where('to_user_id', $agent->id);
            })
            ->orWhere(function($query) use ($admin, $agent) {
                $query->where('from_user_id', $agent->id)
                      ->where('to_user_id', $admin->id);
            })
            ->with(['fromUser', 'toUser'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Mark messages as read when admin views them
        Message::where('from_user_id', $agent->id)
            ->where('to_user_id', $admin->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return view('admin.chat.show', compact('messages', 'agent'));
    }

    /**
     * Send a reply to an agent.
     */
    public function reply(Request $request, $encryptedAgentId)
    {
        // Decrypt the agent ID from URL
        try {
            $agentId = decryptId($encryptedAgentId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted agent ID in reply', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'route' => $request->path(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted agent ID access attempt in reply', [
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $admin = Auth::user();
        $agent = User::where('role', 'agent')->findOrFail($agentId);
        
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);
        
        $message = Message::create([
            'from_user_id' => $admin->id,
            'to_user_id' => $agent->id,
            'message' => $validated['message'],
            'is_read' => false,
        ]);
        
        // Broadcast the message event (to all including sender)
        broadcast(new MessageSent($message));
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Message sent successfully.']);
        }
        
        // Encrypt agent ID before redirecting
        $encryptedId = encryptId($agent->id);
        return redirect()->route('admin.chat.show', $encryptedId)->with('success', 'Message sent successfully.');
    }

    /**
     * Get messages via API (for polling).
     */
    public function getMessages(Request $request, $encryptedAgentId)
    {
        // Decrypt the agent ID from URL
        try {
            $agentId = decryptId($encryptedAgentId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted agent ID in getMessages', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'route' => $request->path(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted agent ID access attempt in getMessages', [
                'encrypted_value' => $encryptedAgentId,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $admin = Auth::user();
        $agent = User::where('role', 'agent')->findOrFail($agentId);
        
        $lastMessageId = $request->query('last_message_id', 0);
        
        $messages = Message::where(function($query) use ($admin, $agent) {
                $query->where('from_user_id', $admin->id)
                      ->where('to_user_id', $agent->id);
            })
            ->orWhere(function($query) use ($admin, $agent) {
                $query->where('from_user_id', $agent->id)
                      ->where('to_user_id', $admin->id);
            })
            ->where('id', '>', $lastMessageId)
            ->with(['fromUser', 'toUser'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Mark messages as read when admin views them
        Message::where('from_user_id', $agent->id)
            ->where('to_user_id', $admin->id)
            ->where('is_read', false)
            ->where('id', '>', $lastMessageId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        
        return response()->json([
            'messages' => $messages->map(function($message) use ($admin) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'from_user_id' => $message->from_user_id,
                    'to_user_id' => $message->to_user_id,
                    'sender_name' => $message->from_user_id === $admin->id 
                        ? 'You' 
                        : $message->fromUser->first_name . ' ' . $message->fromUser->last_name,
                    'created_at' => $message->created_at->format('M d, Y H:i'),
                    'is_sent' => $message->from_user_id === $admin->id,
                ];
            }),
        ]);
    }

    /**
     * Get unread message count via API (for polling).
     */
    public function getUnreadCount()
    {
        $admin = Auth::user();
        $count = Message::where('to_user_id', $admin->id)
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get notifications list via API (for polling).
     */
    public function getNotificationsList()
    {
        $admin = Auth::user();
        
        // Get all agents who have sent messages to admin or received messages from admin
        $agentIds = Message::where(function($query) use ($admin) {
                $query->where('to_user_id', $admin->id)
                      ->orWhere('from_user_id', $admin->id);
            })
            ->get()
            ->map(function($message) use ($admin) {
                return $message->from_user_id === $admin->id ? $message->to_user_id : $message->from_user_id;
            })
            ->unique()
            ->filter(function($userId) {
                $user = User::find($userId);
                return $user && $user->role === 'agent';
            });
        
        $agentsWithMessages = User::where('role', 'agent')
            ->whereIn('id', $agentIds)
            ->get()
            ->map(function($agent) use ($admin) {
                $agent->unread_count = Message::where('from_user_id', $agent->id)
                    ->where('to_user_id', $admin->id)
                    ->where('is_read', false)
                    ->count();
                $agent->last_message = Message::where(function($query) use ($agent, $admin) {
                        $query->where('from_user_id', $agent->id)
                              ->where('to_user_id', $admin->id);
                    })
                    ->orWhere(function($query) use ($agent, $admin) {
                        $query->where('from_user_id', $admin->id)
                              ->where('to_user_id', $agent->id);
                    })
                    ->latest()
                    ->first();
                return $agent;
            })
            ->sortByDesc(function($agent) {
                return $agent->last_message ? $agent->last_message->created_at : now()->subYears(10);
            })
            ->values();
        
        return response()->json([
            'agents' => $agentsWithMessages->map(function($agent) {
                return [
                    'id' => $agent->id,
                    'first_name' => $agent->first_name,
                    'last_name' => $agent->last_name,
                    'unread_count' => $agent->unread_count,
                    'last_message' => $agent->last_message ? [
                        'message' => $agent->last_message->message,
                        'created_at' => $agent->last_message->created_at->diffForHumans(),
                    ] : null,
                ];
            }),
        ]);
    }
}

