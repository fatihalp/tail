<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class HeadscaleClient
{
    private PendingRequest $http;

    public function __construct()
    {
        $this->http = Http::baseUrl(rtrim(config('headscale.url'), '/'))
            ->withToken(config('headscale.api_key'))
            ->acceptJson()
            ->throw();
    }

    public function getNodes(): array
    {
        return $this->http->get('/api/v1/node')->json('nodes', []);
    }

    public function getNode(string $id): array
    {
        return $this->http->get("/api/v1/node/{$id}")->json('node', []);
    }

    public function deleteNode(string $id): void
    {
        $this->http->delete("/api/v1/node/{$id}");
    }

    public function expireNode(string $id): array
    {
        return $this->http->post("/api/v1/node/{$id}/expire")->json('node', []);
    }

    public function renameNode(string $id, string $name): array
    {
        return $this->http->post("/api/v1/node/{$id}/rename/{$name}")->json('node', []);
    }

    public function getNodeRoutes(string $id): array
    {
        return $this->http->get("/api/v1/node/{$id}/routes")->json('routes', []);
    }

    public function enableRoute(string $routeId): void
    {
        $this->http->post("/api/v1/routes/{$routeId}/enable");
    }

    public function disableRoute(string $routeId): void
    {
        $this->http->post("/api/v1/routes/{$routeId}/disable");
    }

    public function getUsers(): array
    {
        return $this->http->get('/api/v1/user')->json('users', []);
    }

    public function getUser(string $name): array
    {
        return $this->http->get("/api/v1/user/{$name}")->json('user', []);
    }

    public function createUser(string $name): array
    {
        return $this->http->post('/api/v1/user', ['name' => $name])->json('user', []);
    }

    public function deleteUser(string $name): void
    {
        $this->http->delete("/api/v1/user/{$name}");
    }

    public function renameUser(string $oldName, string $newName): array
    {
        return $this->http->post("/api/v1/user/{$oldName}/rename/{$newName}")->json('user', []);
    }

    public function getApiKeys(): array
    {
        return $this->http->get('/api/v1/apikey')->json('apiKeys', []);
    }

    public function getPreAuthKeys(string $user): array
    {
        return $this->http->get('/api/v1/preauthkey', ['user' => $user])->json('preAuthKeys', []);
    }

    public function createPreAuthKey(string $user, bool $reusable = false, bool $ephemeral = false, ?string $expiration = null): array
    {
        return $this->http->post('/api/v1/preauthkey', array_filter([
            'user'       => $user,
            'reusable'   => $reusable,
            'ephemeral'  => $ephemeral,
            'expiration' => $expiration,
        ]))->json('preAuthKey', []);
    }

    public function expirePreAuthKey(string $user, string $key): void
    {
        $this->http->post('/api/v1/preauthkey/expire', ['user' => $user, 'key' => $key]);
    }
}
