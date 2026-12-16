<?php

namespace App\Services;

use App\Exceptions\AiException;
use GuzzleHttp\Exception\TransferException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiClient
{
    public function aiSupport(string $istruzioni, string $testo): array
    {
        try {
            $response = Http::withToken(
                config('services.groq.key')
            )
                ->timeout(30)
                // Certificati delle autorità (cacert.pem nella cartella del progetto):
                // servono a cURL per verificare il certificato HTTPS di Groq.
                ->withOptions(['verify' => base_path('cacert.pem')])
                ->post(
                    config('services.groq.url'),
                    [
                        'model' => config('services.groq.model'),
                        'temperature' =>0.7,
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => $istruzioni
                            ],
                            [
                                'role' => 'user',
                                'content' => $testo
                            ]
                        ],
                        'response_format' => ['type' => 'json_object']
                    ]
                );
        } catch (ConnectionException | TransferException $e) {
            // Nessuna risposta dal fornitore: rete assente, timeout, certificati...
            Log::warning('AI: richiesta non riuscita', ['errore' => $e->getMessage()]);
            throw new AiException('Servizio AI non raggiungibile, riprova più tardi.', 503);
        }

        if ($response->status() === 429) {
            throw new AiException('Troppe richieste al servizio AI, riprova tra poco.', 429);
        }

        if ($response->failed()) {
            // Il dettaglio dell'errore (chiave sbagliata, modello inesistente...)
            // va nel log del server: storage/logs/laravel.log.
            // All'utente arriva solo un messaggio generico.
            Log::warning('AI: errore dal fornitore', [
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);
            throw new AiException('Servizio AI non disponibile, riprova più tardi.', 502);
        }

        $contenuto= $response->json('choices.0.message.content');
        $dati = json_decode( (string) $contenuto, true);
        if (!is_array($dati)){
            throw new AiException("Il modello non ha restituito un JSON valido.", 502);
        }
        return $dati;
    }
}
