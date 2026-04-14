<x-mail::message>
# Activation de votre compte ValidEtu

Bonjour,

Utilisez le code ci-dessous pour activer votre compte ou vous connecter à la plateforme :

<x-mail::panel>
## {{ $code }}
</x-mail::panel>

Ce code expirera dans 15 minutes. Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email.

Merci,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
