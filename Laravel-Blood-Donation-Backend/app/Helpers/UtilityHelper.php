<?php

/**
 * Summary of apiResponse
 * @param bool $status
 * @param int $statusCode
 * @param string $message
 * @param array|object|string $data
 * @return Illuminate\Http\JsonResponse
 */
function apiResponse($status = true, $statusCode = 200, $message = "", $data = []) {

	// Check if $data is a paginated result
	if ($data instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
		$pagination = [
			'current_page' => $data->currentPage(),
			'per_page' => $data->perPage(),
			'total' => $data->total(),
			'last_page' => $data->lastPage(),
			'from' => $data->firstItem(),
			'to' => $data->lastItem(),
			'next_page_url' => $data->nextPageUrl(),
			'prev_page_url' => $data->previousPageUrl(),
			'data' => $data->items(),
		];
		$data = $pagination;
	}

	return response()->json([
		'success' => $status,
		'hasError' => !$status,
		'status' => $statusCode,
		'message' => $message,
		'data' => $data
	], $statusCode);
}
