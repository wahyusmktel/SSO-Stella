<?php

namespace App\Http\Controllers;

use App\Models\SsoAuthorizationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    public function authorize(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'redirect_uri' => ['required', 'url'],
            'state' => ['nullable', 'string', 'max:512'],
        ]);

        $client = $this->client($validated['client_id']);

        abort_unless($client && $this->redirectAllowed($client, $validated['redirect_uri']), 403, 'SSO client tidak valid.');

        if (! Auth::check()) {
            return redirect()->guest(route('login'));
        }

        $plainCode = Str::random(80);

        SsoAuthorizationCode::create([
            'user_id' => Auth::id(),
            'client_id' => $validated['client_id'],
            'code_hash' => hash('sha256', $plainCode),
            'redirect_uri' => $validated['redirect_uri'],
            'state' => $validated['state'] ?? null,
            'expires_at' => now()->addMinutes(config('sso.code_ttl_minutes')),
        ]);

        return redirect()->away($validated['redirect_uri'].'?'.http_build_query([
            'code' => $plainCode,
            'state' => $validated['state'] ?? null,
        ]));
    }

    public function token(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'client_secret' => ['required', 'string'],
            'code' => ['required', 'string'],
            'redirect_uri' => ['required', 'url'],
        ]);

        $client = $this->client($validated['client_id']);

        if (! $client || ! hash_equals((string) $client['secret'], $validated['client_secret'])) {
            return response()->json(['message' => 'Client SSO tidak valid.'], 401);
        }

        $authCode = SsoAuthorizationCode::query()
            ->with('user')
            ->where('client_id', $validated['client_id'])
            ->where('code_hash', hash('sha256', $validated['code']))
            ->whereNull('used_at')
            ->first();

        if (! $authCode || $authCode->expires_at->isPast() || $authCode->redirect_uri !== $validated['redirect_uri']) {
            return response()->json(['message' => 'Kode SSO tidak valid atau sudah kedaluwarsa.'], 422);
        }

        $authCode->forceFill(['used_at' => now()])->save();

        $payload = [
            'iss' => config('sso.issuer'),
            'aud' => $validated['client_id'],
            'sub' => (string) $authCode->user->id,
            'email' => $authCode->user->email,
            'name' => $authCode->user->name,
            'account_type' => $authCode->user->account_type,
            'identifier' => $authCode->user->identifier,
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(config('sso.token_ttl_minutes'))->timestamp,
        ];

        return response()->json([
            'token_type' => 'Bearer',
            'expires_in' => config('sso.token_ttl_minutes') * 60,
            'id_token' => $this->signToken($payload, $client['secret']),
            'user' => [
                'id' => $payload['sub'],
                'email' => $payload['email'],
                'name' => $payload['name'],
                'account_type' => $payload['account_type'],
                'identifier' => $payload['identifier'],
            ],
        ]);
    }

    private function client(string $clientId): ?array
    {
        $client = config("sso.clients.$clientId");

        return filled($client['secret'] ?? null) ? $client : null;
    }

    private function redirectAllowed(array $client, string $redirectUri): bool
    {
        return in_array($redirectUri, $client['redirect_uris'] ?? [], true);
    }

    private function signToken(array $payload, string $secret): string
    {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $body = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = hash_hmac('sha256', "$header.$body", $secret, true);

        return "$header.$body.".$this->base64UrlEncode($signature);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
