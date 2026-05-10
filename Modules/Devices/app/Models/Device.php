<?php

namespace Modules\Devices\app\Models;

use App\Services\HeadscaleClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Device extends Model
{
    protected $table = 'headscale_devices';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $casts = [
        'ip_addresses' => 'array',
        'tags'         => 'array',
        'raw'          => 'array',
        'last_seen'    => 'datetime',
        'expiry'       => 'datetime',
        'synced_at'    => 'datetime',
        'is_online'    => 'boolean',
        'is_expired'   => 'boolean',
    ];

    protected $fillable = [
        'id', 'name', 'owner_name', 'ip_addresses', 'os', 'os_version',
        'tags', 'last_seen', 'expiry', 'is_online', 'is_expired', 'raw', 'synced_at',
    ];

    public static function syncFromApi(): void
    {
        $nodes = app(HeadscaleClient::class)->getNodes();
        $now   = now();

        foreach ($nodes as $node) {
            $expiry    = data_get($node, 'expiry');
            $isExpired = $expiry && $expiry !== '0001-01-01T00:00:00Z' && Carbon::parse($expiry)->isPast();
            $lastSeen  = data_get($node, 'lastSeen');
            $isOnline  = $lastSeen && Carbon::parse($lastSeen)->diffInMinutes($now) < 5;

            static::updateOrCreate(['id' => $node['id']], [
                'name'         => $node['givenName'] ?? $node['name'] ?? '',
                'owner_name'   => data_get($node, 'user.name'),
                'ip_addresses' => data_get($node, 'ipAddresses', []),
                'os'           => data_get($node, 'hostInfo.os'),
                'os_version'   => data_get($node, 'hostInfo.osVersion'),
                'tags'         => data_get($node, 'validTags', []),
                'last_seen'    => $lastSeen ? Carbon::parse($lastSeen) : null,
                'expiry'       => $expiry && $expiry !== '0001-01-01T00:00:00Z' ? Carbon::parse($expiry) : null,
                'is_online'    => $isOnline,
                'is_expired'   => $isExpired,
                'raw'          => $node,
                'synced_at'    => $now,
            ]);
        }
    }

    public static function deleteFromHeadscale(string $id): void
    {
        app(HeadscaleClient::class)->deleteNode($id);
        static::destroy($id);
    }

    public static function expireInHeadscale(string $id): void
    {
        app(HeadscaleClient::class)->expireNode($id);
        static::where('id', $id)->update(['is_expired' => true]);
    }

    public static function renameInHeadscale(string $id, string $name): void
    {
        app(HeadscaleClient::class)->renameNode($id, $name);
        static::where('id', $id)->update(['name' => $name]);
    }

    public function getRoutes(): array
    {
        return app(HeadscaleClient::class)->getNodeRoutes($this->id);
    }

    public function ipList(): string
    {
        return implode(', ', $this->ip_addresses ?? []);
    }
}
