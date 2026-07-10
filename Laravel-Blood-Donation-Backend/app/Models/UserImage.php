<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserImage extends Model {
	use HasFactory;

	protected $fillable = [
		'user_id',
		'image_type',
		'image_path',
		'storage_disk',
	];

	/**
	 * Get the user that owns the image
	 */
	public function user() {
		return $this->belongsTo(User::class);
	}

	/**
	 * Get the full URL to the image
	 */
	public function getUrlAttribute() {
		if (!$this->image_path) {
			return null;
		}

		return asset('storage/' . $this->image_path);
	}
}
