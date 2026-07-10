<?php

namespace Modules\Genarel\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class AppVersion extends Model {
    protected $table = 'app_versions';

    protected $fillable = [
        'version',
        'version_code',
        'platform',
        'download_url',
        'update_type',
        'changelog',
        'is_active',
        'min_version_code',
        'max_version_code',
        'file_size',
        'release_notes',
        'zila_id',
        'upazila_id',
        'min_android_version',
        'max_android_version',
        'supported_android_versions',
        'device_abi',
    ];

    protected $casts = [
        'version_code' => 'integer',
        'is_active' => 'boolean',
        'min_version_code' => 'integer',
        'max_version_code' => 'integer',
        'file_size' => 'integer',
        'min_android_version' => 'integer',
        'max_android_version' => 'integer',
        'supported_android_versions' => 'array',
    ];

    /**
     * Scope to get active versions only
     */
    public function scopeActive($query) {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by platform
     */
    public function scopePlatform($query, $platform) {
        return $query->where('platform', $platform);
    }

    /**
     * Relationship to Zila
     */
    public function zila() {
        return $this->belongsTo(Zila::class);
    }

    /**
     * Relationship to Upazila
     */
    public function upazila() {
        return $this->belongsTo(Upazila::class);
    }

    /**
     * Get the latest version for a platform based on user location, Android version, and device ABI
     */
    public static function getLatestVersion($platform = 'android', $zilaId = null, $upazilaId = null, $androidVersion = null, $deviceAbi = null) {
        $query = self::active()->platform($platform);

        // Filter by location: upazila-specific > zila-specific > global
        if ($upazilaId) {
            // User has upazila: show upazila-specific + zila-specific + global
            $query->where(function ($q) use ($upazilaId, $zilaId) {
                // Versions specific to user's upazila
                $q->where('upazila_id', $upazilaId)
                    // Or versions specific to user's zila (but no upazila specified)
                    ->orWhere(function ($q2) use ($zilaId) {
                        $q2->where('zila_id', $zilaId)
                            ->whereNull('upazila_id');
                    })
                    // Or versions with no location (global versions)
                    ->orWhere(function ($q3) {
                        $q3->whereNull('zila_id')
                            ->whereNull('upazila_id');
                    });
            });
        }
        // User only has zila (no upazila): show zila-specific + global
        elseif ($zilaId) {
            $query->where(function ($q) use ($zilaId) {
                // Versions specific to user's zila
                $q->where(function ($q2) use ($zilaId) {
                    $q2->where('zila_id', $zilaId)
                        ->whereNull('upazila_id');
                })
                    // Or versions with no location (global versions)
                    ->orWhere(function ($q3) {
                        $q3->whereNull('zila_id')
                            ->whereNull('upazila_id');
                    });
            });
        }
        // User has no location: show only global versions
        else {
            $query->whereNull('zila_id')
                ->whereNull('upazila_id');
        }

        // Filter by Android version if provided
        if ($platform === 'android' && $androidVersion !== null) {
            $query->where(function ($q) use ($androidVersion) {
                // Version supports this Android version if:
                // 1. No Android version restrictions (null values)
                // 2. Android version is within min/max range
                // 3. Android version is in supported_android_versions array
                $q->where(function ($q2) {
                    // No restrictions
                    $q2->whereNull('min_android_version')
                        ->whereNull('max_android_version')
                        ->whereNull('supported_android_versions');
                })
                    ->orWhere(function ($q3) use ($androidVersion) {
                        // Within min/max range
                        $q3->where(function ($q4) use ($androidVersion) {
                            $q4->where(function ($q5) use ($androidVersion) {
                                $q5->whereNull('min_android_version')
                                    ->orWhere('min_android_version', '<=', $androidVersion);
                            })
                                ->where(function ($q6) use ($androidVersion) {
                                    $q6->whereNull('max_android_version')
                                        ->orWhere('max_android_version', '>=', $androidVersion);
                                });
                        });
                    })
                    ->orWhere(function ($q7) use ($androidVersion) {
                        // In supported_android_versions array
                        $q7->whereNotNull('supported_android_versions')
                            ->whereJsonContains('supported_android_versions', $androidVersion);
                    });
            });
        }

        // Filter by device ABI
        // If device_abi is provided, show ABI-specific versions first, then global (null) versions
        // If device_abi is not provided, show only global (null) versions
        if ($platform === 'android') {
            if ($deviceAbi !== null) {
                // User provided ABI: prioritize ABI-specific versions, fallback to global
                $query->where(function ($q) use ($deviceAbi) {
                    $q->where('device_abi', $deviceAbi)
                        ->orWhereNull('device_abi'); // Global versions as fallback
                });
            } else {
                // User didn't provide ABI: show only global versions
                $query->whereNull('device_abi');
            }
        }

        return $query->orderBy('version_code', 'desc')->first();
    }

    /**
     * Check if an update is available for the given version code
     */
    public static function isUpdateAvailable($currentVersionCode, $platform = 'android') {
        $latestVersion = self::getLatestVersion($platform);

        if (!$latestVersion) {
            return false;
        }

        // Check if current version is less than latest version
        if ($currentVersionCode < $latestVersion->version_code) {
            return true;
        }

        return false;
    }
}
