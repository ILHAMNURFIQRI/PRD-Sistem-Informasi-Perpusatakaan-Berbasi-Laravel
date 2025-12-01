<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class GroqService
{
    protected $client;
    protected $apiKey;
    protected $apiUrl;
    protected $model;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.groq.api_key');
        $this->apiUrl = config('services.groq.api_url');
        $this->model = config('services.groq.model');
    }

    /**
     * Ask a question about a book
     *
     * @param string $bookTitle
     * @param string $bookAuthor
     * @param string $userQuestion
     * @return array
     */
    public function askAboutBook(string $bookTitle, string $bookAuthor, string $userQuestion): array
    {
        try {
            // Build the context with book information
            $context = "Buku yang ditanyakan: \"$bookTitle\" oleh $bookAuthor.\n\n";
            $context .= "Pertanyaan: $userQuestion\n\n";
            $context .= "Berikan jawaban yang informatif dan relevan dalam bahasa Indonesia.";

            $response = $this->client->post($this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Kamu adalah asisten perpustakaan yang membantu menjawab pertanyaan tentang buku. Berikan jawaban yang informatif, akurat, dan dalam bahasa Indonesia.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $context
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 1024,
                ],
                'timeout' => 30,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (isset($data['choices'][0]['message']['content'])) {
                return [
                    'success' => true,
                    'answer' => $data['choices'][0]['message']['content'],
                ];
            }

            return [
                'success' => false,
                'error' => 'Tidak ada respons dari AI.',
            ];

        } catch (GuzzleException $e) {
            Log::error('Groq API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Terjadi kesalahan saat menghubungi AI. Silakan coba lagi.',
            ];
        } catch (\Exception $e) {
            Log::error('General Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Terjadi kesalahan. Silakan coba lagi.',
            ];
        }
    }
}
