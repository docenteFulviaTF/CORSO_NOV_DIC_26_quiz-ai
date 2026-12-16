<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

// Errore del servizio AI (rete, chiave, limite di richieste...).
// Laravel usa i due metodi qui sotto quando l'eccezione non viene gestita:
// così i controller non devono scrivere try/catch per ogni chiamata al modello.
class AiException extends RuntimeException
{
    // Come registrare l'errore nel log: non serve, perché AiClient ha già
    // scritto il dettaglio. Un metodo report() che non restituisce false
    // dice a Laravel di non aggiungere la registrazione predefinita.
    public function report(): void {}

    // Come trasformare l'errore in risposta: un JSON con il messaggio
    // e il codice di stato (429, 502, 503).
    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], $this->getCode());
    }
}
