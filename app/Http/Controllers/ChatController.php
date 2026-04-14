<?php

namespace App\Http\Controllers;

use App\Models\ChatChannel;
use App\Models\ChatMessage;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(ChatChannel $channel = null)
    {
        $user = Auth::user();
        
        // Récupérer les canaux accessibles
        $channels = ChatChannel::where('etablissement_id', $user->etablissement_id)
            ->where(function($q) use ($user) {
                $q->where('type', 'global')
                  ->orWhere(function($sq) use ($user) {
                      $sq->where('type', 'classe')->where('classe_id', $user->classe_id);
                  })
                  ->orWhere(function($sq) use ($user) {
                      $sq->where('type', 'groupe')->where('groupe_id', $user->groupe_id);
                  });
            })->get();

        // Par défaut, canal global
        if (!$channel) {
            $channel = $channels->where('type', 'global')->first();
        }

        $messages = [];
        if ($channel) {
            $messages = ChatMessage::where('chat_channel_id', $channel->id)
                ->with('user')
                ->latest()
                ->take(50)
                ->get()
                ->reverse();
        }

        return view('chat.index', compact('channels', 'channel', 'messages'));
    }

    public function sendMessage(Request $request, ChatChannel $channel)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $message = ChatMessage::create([
            'chat_channel_id' => $channel->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        // Déclencher un Event pour Reverb
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'status' => 'success',
            'message' => $message->load('user'),
        ]);
    }
}
