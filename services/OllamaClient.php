
<?php

class OllamaClient
{
    private const ENDPOINT = 'http://127.0.0.1:11434/api/chat';

    private string $model;

    public function __construct(?string $model = null)
    {
        $this->model = $model ?? 'qwen2.5:3b';
    }

    /**
     * Envoyer une demande à Ollama
     * et retourner la réponse sous forme de texte.
     */
    public function ask(
        string $system,
        string $userText,
        int $maxTokens = 600
    ): string {

        $payload = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $system
                ],
                [
                    'role' => 'user',
                    'content' => $userText
                ]
            ],
            'stream' => false,
            'options' => [
                'num_predict' => $maxTokens,
                'temperature' => 0.2
            ]
        ];

        $ch = curl_init(self::ENDPOINT);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE
            )
        ]);

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException(
                'Connexion Ollama impossible : ' . $err
            );
        }

        $data = json_decode($raw, true);

        if ($code !== 200) {
            $msg = $data['error'] ?? $raw;
            throw new RuntimeException(
                "Erreur Ollama ($code) : $msg"
            );
        }

        $text = trim(
            $data['message']['content'] ?? ''
        );

        if ($text === '') {
            throw new RuntimeException(
                'Réponse vide de Ollama.'
            );
        }

        return $text;
    }

    /**
     * Envoyer une demande et récupérer un JSON.
     */
    public function askJson(
        string $system,
        string $userText,
        int $maxTokens = 600
    ): array {

        $payload = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $system
                ],
                [
                    'role' => 'user',
                    'content' => $userText
                ]
            ],
            'format' => 'json',
            'stream' => false,
            'options' => [
                'num_predict' => $maxTokens,
                'temperature' => 0.2
            ]
        ];

        $ch = curl_init(self::ENDPOINT);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE
            )
        ]);

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException(
                'Connexion Ollama impossible : ' . $err
            );
        }

        $response = json_decode($raw, true);

        if ($code !== 200) {
            $msg = $response['error'] ?? $raw;
            throw new RuntimeException(
                "Erreur Ollama ($code) : $msg"
            );
        }

        $text = trim(
            $response['message']['content'] ?? ''
        );

        $result = json_decode($text, true);

        if (!is_array($result)) {
            throw new RuntimeException(
                'Réponse JSON invalide de Ollama.'
            );
        }

        return $result;
    }
}
