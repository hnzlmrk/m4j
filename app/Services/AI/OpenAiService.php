<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class OpenAiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY'); // Read the API key from the .env file
        $this->apiUrl = 'https://api.openai.com/v1/chat/completions';
    }

    /**
     * Sends a message to the OpenAI API and returns the response.
     *
     * @param string $model The model to use for the OpenAI API.
     * @param string $content The content of the message.
     * @param string $role The role of the message sender (default is "user").
     * @return array The response from the OpenAI API.
     * @throws Exception If there is an error with the request.
     */
    public function sendMessage($model, $content, $role = "user")
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(3000)->post($this->apiUrl, [
            'model' => $model,
            'messages' => [
                [
                    'role' => $role ?? 'user',
                    'content' => trim($content),
                ]
            ]
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        if ($response->clientError()) {
            $status = $response->status();
            $error = $response->json();
            throw new Exception("Client error occurred with OpenAI API: " . $status . ' ' . json_encode($error));
        }

        if ($response->serverError()) {
            $status = $response->status();
            $error = $response->json();
            throw new Exception("Server error occurred with OpenAI API: " . $status . ' ' . json_encode($error));
        }

        $status = $response->status();
        $responseBody = $response->body();
        throw new Exception("Unexpected response from OpenAI API: " . $status . ' ' . $responseBody);
    }

    /**
     * Lists available models from the OpenAI API.
     *
     * @return array The list of available models.
     * @throws Exception If there is an error with the request.
     */
    public function listModels()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get('https://api.openai.com/v1/models');

        if ($response->successful()) {
            $models = $response->json();
            return array_column($models['data'], 'id');
        }

        throw new Exception("Failed to retrieve models from OpenAI API: " . $response->status());
    }
}
