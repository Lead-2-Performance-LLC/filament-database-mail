<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Services\Unlayer;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class UnlayerClient
{
    protected string $baseUrl = 'https://api.unlayer.com/v2/';

    protected string $apiKey;

    public function __construct(string $apiKey = '')
    {
        $this->apiKey = $apiKey;
    }

    /**
     * @return array<int, Template>
     *
     * @throws ConnectionException
     */
    public function getTemplates(): array
    {
        $page = 1;
        $templates = [];
        do {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->get($this->baseUrl . 'templates', [
                    'page' => $page,
                    'per_page' => 10,
                    'includesDesign' => false,
                ]);
            $page++;

            /** @var array<array{id: int, name: string, design: ?array<mixed>, displayMode: string, createdAt: string, updatedAt: string}> $data */
            $data = $response->json('data');
            if (empty($data)) {
                break;
            }

            foreach ($data as $template) {
                $templates[$template['id']] = new Template(
                    $template['id'],
                    $template['name'],
                    $template['design'],
                    $template['displayMode'],
                    $template['createdAt'],
                    $template['updatedAt']
                );
            }
        } while (true);

        return $templates;
    }

    public function getTemplate(string $templateId): ?Template
    {
        $response = Http::withBasicAuth($this->apiKey, '')
            ->get($this->baseUrl . 'templates/' . $templateId);

        if ($response->failed()) {
            return null;
        }

        /** @var array{id: int, name: string, design: ?array<mixed>, displayMode: string, createdAt: string, updatedAt: string} $template */
        $template = $response->json('data');

        return new Template(
            $template['id'],
            $template['name'],
            $template['design'],
            $template['displayMode'],
            $template['createdAt'],
            $template['updatedAt']
        );
    }
}
