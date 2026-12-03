<?php

namespace App\Site;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendPulseClient
{
    /**
     * @param  array{nome: string, empresa: string, telefone: string, email: string, interesse: string, mensagem: string}  $quote
     */
    public function sendQuote(array $quote): bool
    {
        $key = config('services.sendpulse.key');

        if (! is_string($key) || $key === '') {
            Log::error('A chave da API SendPulse não está configurada.');

            return false;
        }

        $text = implode("\n", [
            'Pedido de orçamento recebido pelo site da ARVIFOR.',
            '',
            'Nome: '.$quote['nome'],
            'Empresa: '.$quote['empresa'],
            'Telefone: '.$quote['telefone'],
            'E-mail: '.$quote['email'],
            'Interesse: '.$quote['interesse'],
            'Mensagem: '.$quote['mensagem'],
        ]);

        try {
            $response = Http::withToken($key)
                ->acceptJson()
                ->asJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->post('https://api.sendpulse.com/smtp/emails', [
                    'email' => [
                        'html' => base64_encode('<p>'.nl2br(e($text)).'</p>'),
                        'text' => $text,
                        'subject' => 'Orçamento pelo site — '.$quote['nome'],
                        'from' => [
                            'name' => (string) config('services.sendpulse.from_name'),
                            'email' => (string) config('services.sendpulse.from_email'),
                        ],
                        'to' => [[
                            'name' => (string) config('services.sendpulse.to_name'),
                            'email' => (string) config('services.sendpulse.to_email'),
                        ]],
                        'reply_to' => [
                            'name' => $quote['nome'],
                            'email' => $quote['email'],
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Falha ao conectar na API SendPulse.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }

        if ($response->failed() || $response->json('result') === false) {
            Log::warning('A API SendPulse recusou o e-mail.', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            return false;
        }

        return true;
    }
}
