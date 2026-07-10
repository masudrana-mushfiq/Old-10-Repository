<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Donar\Models\Donation;
use Modules\Donar\Models\Donars;
use Modules\User\Models\Upazila;

class StatisticsController extends Controller {
	/**
	 * Get statistics (Total completed donations, Total donors, Total upazilas).
	 */
	public function getStatistics(Request $request) {
		try {
			$statistics = [
				'total_completed_donations' => Donation::where('status', 'completed')->count(),
				'total_donors' => Donars::count(),
				'total_upazilas' => Upazila::count(),
			];

			return apiResponse(true, 200, 'Statistics retrieved successfully', $statistics);
		} catch (\Exception $e) {
			return apiResponse(false, 500, 'Failed to retrieve statistics', [
				'error' => $e->getMessage()
			]);
		}
	}
}
