<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnviarOrcamentoRequest;
use App\Site\SendPulseClient;
use Illuminate\Http\JsonResponse;

class OrcamentoController extends Controller
{
    public function __invoke(EnviarOrcamentoRequest $request, SendPulseClient $client): JsonResponse
    {
        $sent = $client->sendQuote($request->safe()->only([
            'nome',
            'empresa',
            'telefone',
            'email',
            'interesse',
            'mensagem',
        ]));

        if (! $sent) {
            return response()->json([
                'message' => 'Não foi possível enviar o e-mail agora. Tente novamente ou use o WhatsApp.',
            ], 502);
        }

        return response()->json([
            'message' => 'Mensagem enviada por e-mail. A ARVIFOR retornará pelo endereço informado.',
        ]);
    }
}
