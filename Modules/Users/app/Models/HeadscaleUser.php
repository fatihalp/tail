<?php

namespace Modules\Users\app\Models;

use App\Services\HeadscaleClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class HeadscaleUser extends Model
{
    protected $table = 'headscale_users';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['id', 'name', 'created_at'];

    protected $casts = ['created_at' => 'datetime'];

    public static function syncFromApi(): void
    {
        $users = app(HeadscaleClient::class)->getUsers();

        foreach ($users as $user) {
            $createdAt = data_get($user, 'createdAt');

            static::updateOrCreate(['id' => $user['id'] ?? $user['name']], [
                'name'       => $user['name'],
                'created_at' => $createdAt ? Carbon::parse($createdAt) : null,
            ]);
        }
    }

    public static function createInHeadscale(string $name): self
    {
        $user = app(HeadscaleClient::class)->createUser($name);
        return static::updateOrCreate(['id' => $user['id'] ?? $name], [
            'name'       => $user['name'],
            'created_at' => isset($user['createdAt']) ? Carbon::parse($user['createdAt']) : now(),
        ]);
    }

    public static function deleteFromHeadscale(string $name): void
    {
        app(HeadscaleClient::class)->deleteUser($name);
        static::where('name', $name)->delete();
    }

    public static function renameInHeadscale(string $oldName, string $newName): void
    {
        app(HeadscaleClient::class)->renameUser($oldName, $newName);
        static::where('name', $oldName)->update(['name' => $newName]);
    }

    public function preAuthKeys(): array
    {
        return app(HeadscaleClient::class)->getPreAuthKeys($this->name);
    }

    public function createPreAuthKey(bool $reusable = false, bool $ephemeral = false, ?string $expiration = null): array
    {
        return app(HeadscaleClient::class)->createPreAuthKey($this->name, $reusable, $ephemeral, $expiration);
    }
}
