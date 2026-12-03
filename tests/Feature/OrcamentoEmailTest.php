<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrcamentoEmailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.sendpulse.key' => 'test-key',
            'services.sendpulse.from_name' => 'ARVIFOR Industrial',
            'services.sendpulse.from_email' => 'contato@arvifor.com.br',
            'services.sendpulse.to_name' => 'ARVIFOR Industrial',
            'services.sendpulse.to_email' => 'contato@arvifor.com.br',
        ]);
    }

    public function test_a_complete_quote_is_sent_through_sendpulse(): void
    {
        Http::fake([
            'https://api.sendpulse.com/smtp/emails' => Http::response(['result' => true, 'id' => 'email-1']),
        ]);

        $response = $this->postJson(route('site.quote'), $this->quote());

        $response->assertOk();
        $response->assertJsonPath('message', 'Mensagem enviada por e-mail. A ARVIFOR retornará pelo endereço informado.');

        Http::assertSent(function ($request): bool {
            $email = $request['email'];

            return $request->url() === 'https://api.sendpulse.com/smtp/emails'
                && $request->hasHeader('Authorization', 'Bearer test-key')
                && $email['subject'] === 'Orçamento pelo site — Ana Souza'
                && $email['from']['email'] === 'contato@arvifor.com.br'
                && $email['to'][0]['email'] === 'contato@arvifor.com.br'
                && $email['reply_to']['email'] === 'ana@metalsul.com.br'
                && $email['text'] === implode("\n", [
                    'Pedido de orçamento recebido pelo site da ARVIFOR.',
                    '',
                    'Nome: Ana Souza',
                    'Empresa: Metalúrgica Sul',
                    'Telefone: (11) 98888-7766',
                    'E-mail: ana@metalsul.com.br',
                    'Interesse: Corte a Laser',
                    'Mensagem: Preciso de corte a laser em chapa de 3 mm.',
                ])
                && base64_decode($email['html'], true) !== false;
        });
    }

    public function test_incomplete_quotes_are_rejected_before_calling_sendpulse(): void
    {
        Http::fake();

        $response = $this->postJson(route('site.quote'), [
            'nome' => 'Ana Souza',
            'email' => 'ana@empresa',
            'telefone' => '11988887766',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['empresa', 'telefone', 'email', 'interesse', 'mensagem']);
        Http::assertNothingSent();
    }

    public function test_email_sending_fails_closed_when_the_api_key_is_missing(): void
    {
        config(['services.sendpulse.key' => null]);
        Http::fake();

        $response = $this->postJson(route('site.quote'), $this->quote());

        $response->assertStatus(502);
        Http::assertNothingSent();
    }

    /**
     * @return array<string, string>
     */
    private function quote(): array
    {
        return [
            'nome' => 'Ana Souza',
            'empresa' => 'Metalúrgica Sul',
            'telefone' => '(11) 98888-7766',
            'email' => 'ana@metalsul.com.br',
            'interesse' => 'Corte a Laser',
            'mensagem' => 'Preciso de corte a laser em chapa de 3 mm.',
        ];
    }
}
