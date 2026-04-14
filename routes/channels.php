<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('chat.{channelId}', function ($user, $channelId) {
    // Vérifier si l'utilisateur a accès à ce canal (à améliorer avec la logique métier)
    return ['id' => $user->id, 'name' => $user->name];
});
