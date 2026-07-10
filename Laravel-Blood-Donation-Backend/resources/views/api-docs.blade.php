<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>API Documentation</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		:root {
			--bg: #0b1220;
			--panel: #0f172a;
			--muted: #94a3b8;
			--text: #e2e8f0;
			--accent: #22d3ee;
			--border: #1e293b;
			--success: #10b981;
			--warning: #f59e0b;
			--danger: #ef4444;
		}

		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
			background: linear-gradient(180deg, #0b1220 0%, #0a0f1a 100%);
			color: var(--text);
			line-height: 1.6;
		}

		.wrapper {
			display: flex;
			min-height: 100vh;
		}

		.sidebar {
			width: 280px;
			background: rgba(15, 23, 42, 0.95);
			border-right: 1px solid var(--border);
			padding: 24px;
			position: sticky;
			top: 0;
			height: 100vh;
			overflow-y: auto;
			flex-shrink: 0;
		}

		.sidebar-title {
			font-size: 18px;
			font-weight: 700;
			margin-bottom: 20px;
			color: var(--accent);
		}

		.sidebar-search {
			margin-bottom: 20px;
		}

		.input {
			background: var(--bg);
			border: 1px solid var(--border);
			color: var(--text);
			padding: 10px 14px;
			border-radius: 8px;
			width: 100%;
			outline: none;
			font-size: 13px;
		}

		.category-nav {
			list-style: none;
			padding: 0;
			margin: 0;
		}

		.category-nav-item {
			margin-bottom: 8px;
		}

		.category-nav-link {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 10px 12px;
			border-radius: 8px;
			color: var(--muted);
			text-decoration: none;
			transition: all 0.2s;
			cursor: pointer;
		}

		.category-nav-link:hover {
			background: rgba(34, 211, 238, 0.1);
			color: var(--text);
		}

		.category-nav-link.active {
			background: rgba(34, 211, 238, 0.15);
			color: var(--accent);
			border-left: 3px solid var(--accent);
		}

		.category-section.hidden {
			display: none !important;
		}

		.show-all-btn {
			width: 100%;
			margin-top: 12px;
			padding: 10px;
			background: rgba(34, 211, 238, 0.1);
			border: 1px solid var(--accent);
			color: var(--accent);
			border-radius: 8px;
			cursor: pointer;
			font-weight: 600;
			font-size: 13px;
			transition: all 0.2s;
		}

		.show-all-btn:hover {
			background: rgba(34, 211, 238, 0.2);
		}

		.show-all-btn.hidden {
			display: none;
		}

		.keyboard-shortcut {
			background: rgba(148, 163, 184, 0.2);
			padding: 2px 6px;
			border-radius: 4px;
			font-size: 11px;
			font-family: monospace;
			margin-left: 8px;
			color: var(--muted);
		}

		.quick-actions-menu {
			position: fixed;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			background: var(--panel);
			border: 2px solid var(--accent);
			border-radius: 12px;
			padding: 24px;
			z-index: 10000;
			min-width: 400px;
			box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
			display: none;
		}

		.quick-actions-menu.show {
			display: block;
		}

		.quick-actions-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 20px;
			padding-bottom: 12px;
			border-bottom: 1px solid var(--border);
		}

		.quick-actions-title {
			font-size: 18px;
			font-weight: 700;
			color: var(--accent);
		}

		.close-btn {
			background: transparent;
			border: none;
			color: var(--muted);
			font-size: 24px;
			cursor: pointer;
			padding: 0;
			width: 30px;
			height: 30px;
			display: flex;
			align-items: center;
			justify-content: center;
			border-radius: 4px;
			transition: all 0.2s;
		}

		.close-btn:hover {
			background: rgba(239, 68, 68, 0.2);
			color: var(--danger);
		}

		.quick-action-item {
			padding: 12px;
			margin-bottom: 8px;
			border-radius: 8px;
			cursor: pointer;
			display: flex;
			justify-content: space-between;
			align-items: center;
			transition: all 0.2s;
			border: 1px solid transparent;
		}

		.quick-action-item:hover {
			background: rgba(34, 211, 238, 0.1);
			border-color: var(--accent);
		}

		.quick-action-label {
			font-weight: 500;
			color: var(--text);
		}

		.overlay {
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: rgba(0, 0, 0, 0.7);
			z-index: 9999;
			display: none;
		}

		.overlay.show {
			display: block;
		}

		.breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 16px;
			padding: 12px;
			background: rgba(15, 23, 42, 0.5);
			border-radius: 8px;
			font-size: 14px;
		}

		.breadcrumb-item {
			color: var(--muted);
			cursor: pointer;
			transition: color 0.2s;
		}

		.breadcrumb-item:hover {
			color: var(--accent);
		}

		.breadcrumb-item.active {
			color: var(--accent);
			font-weight: 600;
		}

		.breadcrumb-separator {
			color: var(--muted);
		}

		.current-category-indicator {
			display: inline-block;
			padding: 4px 10px;
			background: rgba(34, 211, 238, 0.15);
			border: 1px solid var(--accent);
			border-radius: 6px;
			font-size: 12px;
			font-weight: 600;
			color: var(--accent);
			margin-left: 12px;
		}

		.category-nav-count {
			background: rgba(34, 211, 238, 0.2);
			color: var(--accent);
			padding: 2px 8px;
			border-radius: 10px;
			font-size: 11px;
			font-weight: 600;
		}

		.main-content {
			flex: 1;
			padding: 40px;
			max-width: calc(100vw - 280px);
		}

		.header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin-bottom: 30px;
			flex-wrap: wrap;
			gap: 20px;
		}

		.title {
			font-size: 32px;
			font-weight: 700;
			letter-spacing: 0.2px;
		}

		.controls {
			display: flex;
			gap: 12px;
			align-items: center;
		}

		.pill {
			background: rgba(34, 211, 238, 0.12);
			color: var(--accent);
			border: 1px solid rgba(34, 211, 238, 0.35);
			padding: 8px 14px;
			border-radius: 999px;
			font-weight: 600;
			font-size: 14px;
		}

		.btn-action {
			background: rgba(34, 211, 238, 0.1);
			border: 1px solid var(--border);
			color: var(--accent);
			padding: 8px 16px;
			border-radius: 8px;
			cursor: pointer;
			font-size: 13px;
			font-weight: 500;
			transition: all 0.2s;
		}

		.btn-action:hover {
			background: rgba(34, 211, 238, 0.2);
			border-color: var(--accent);
		}

		.filters {
			display: flex;
			gap: 8px;
			margin: 20px 0;
			align-items: center;
			flex-wrap: wrap;
		}

		.toggle {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 14px;
			border: 1px solid var(--border);
			border-radius: 10px;
			cursor: pointer;
			background: #0b1220;
			color: var(--muted);
			font-size: 13px;
			font-weight: 500;
			transition: all 0.2s;
		}

		.toggle:hover {
			border-color: var(--accent);
			color: var(--text);
		}

		.toggle.active {
			border-color: var(--accent);
			color: var(--text);
			background: rgba(34, 211, 238, 0.1);
		}

		.category-section {
			margin-bottom: 40px;
			scroll-margin-top: 20px;
		}

		.category-header {
			background: rgba(15, 23, 42, 0.95);
			border: 1px solid var(--border);
			border-radius: 12px;
			padding: 20px 24px;
			margin-bottom: 16px;
			cursor: pointer;
			display: flex;
			align-items: center;
			justify-content: space-between;
			transition: all 0.3s;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
		}

		.category-header:hover {
			background: rgba(15, 23, 42, 1);
			border-color: var(--accent);
		}

		.category-title {
			font-size: 22px;
			font-weight: 700;
			color: var(--text);
			display: flex;
			align-items: center;
			gap: 12px;
		}

		.category-count {
			background: rgba(34, 211, 238, 0.15);
			color: var(--accent);
			padding: 4px 10px;
			border-radius: 12px;
			font-size: 13px;
			font-weight: 600;
		}

		.category-toggle {
			color: var(--muted);
			font-size: 18px;
			transition: transform 0.3s;
		}

		.category-toggle.expanded {
			transform: rotate(180deg);
		}

		.category-content {
			overflow: visible;
			max-height: none;
		}

		.category-content.collapsed {
			display: none;
		}

		.endpoint-card {
			background: rgba(15, 23, 42, 0.85);
			border: 1px solid var(--border);
			border-radius: 14px;
			padding: 24px;
			margin-bottom: 24px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
			transition: all 0.3s;
		}

		.endpoint-card:hover {
			border-color: rgba(34, 211, 238, 0.5);
			box-shadow: 0 10px 40px rgba(34, 211, 238, 0.1);
		}

		.endpoint-header {
			display: flex;
			align-items: flex-start;
			gap: 16px;
			margin-bottom: 20px;
			padding-bottom: 16px;
			border-bottom: 1px solid var(--border);
		}

		.method-badge {
			font-weight: 700;
			font-size: 13px;
			border-radius: 6px;
			padding: 6px 12px;
			display: inline-block;
			min-width: 70px;
			text-align: center;
		}

		.GET {
			background: #dcfce7;
			color: #166534;
		}

		.POST {
			background: #dbeafe;
			color: #1e3a8a;
		}

		.PUT, .PATCH {
			background: #fef3c7;
			color: #92400e;
		}

		.DELETE {
			background: #fee2e2;
			color: #991b1b;
		}

		.endpoint-path {
			flex: 1;
		}

		.path-code {
			font-family: 'Courier New', monospace;
			font-size: 17px;
			color: var(--accent);
			font-weight: 600;
			word-break: break-all;
			line-height: 1.6;
		}

		.copy-btn {
			cursor: pointer;
			color: var(--accent);
			font-size: 12px;
			padding: 4px 8px;
			border: 1px solid var(--border);
			border-radius: 6px;
			background: #0f172a;
			margin-left: 8px;
			transition: all 0.2s;
		}

		.copy-btn:hover {
			background: rgba(34, 211, 238, 0.1);
		}

		.description {
			color: var(--muted);
			font-size: 15px;
			margin-top: 12px;
			line-height: 1.7;
			padding: 12px;
			background: rgba(34, 211, 238, 0.05);
			border-left: 3px solid var(--accent);
			border-radius: 6px;
		}

		.section {
			margin-top: 24px;
		}

		.section-title {
			font-size: 15px;
			font-weight: 700;
			color: var(--text);
			text-transform: none;
			letter-spacing: 0.3px;
			margin-bottom: 16px;
			display: flex;
			align-items: center;
			gap: 8px;
			padding-bottom: 8px;
			border-bottom: 2px solid var(--border);
		}

		.param-table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 8px;
			background: rgba(11, 18, 32, 0.5);
			border-radius: 8px;
			overflow: hidden;
		}

		.param-table th,
		.param-table td {
			padding: 12px 14px;
			text-align: left;
			border-bottom: 1px solid var(--border);
		}

		.param-table th {
			background: rgba(15, 23, 42, 0.8);
			color: var(--muted);
			font-size: 12px;
			font-weight: 600;
			text-transform: uppercase;
		}

		.param-table td {
			font-size: 14px;
			line-height: 1.6;
		}

		.param-table tr:last-child td {
			border-bottom: none;
		}

		.param-name {
			font-family: 'Courier New', monospace;
			color: var(--accent);
			font-weight: 600;
		}

		.param-type {
			color: var(--muted);
			font-size: 12px;
		}

		.param-desc {
			color: var(--text);
		}

		.required {
			color: var(--danger);
			font-size: 11px;
			font-weight: 600;
			margin-left: 6px;
		}

		.optional {
			color: var(--muted);
			font-size: 11px;
			margin-left: 6px;
		}

		.json-box {
			background: #0b1220;
			border: 1px solid var(--border);
			padding: 16px;
			border-radius: 10px;
			margin-top: 8px;
			position: relative;
		}

		.json-box-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 12px;
		}

		.json-box pre {
			margin: 0;
			font-size: 13px;
			line-height: 1.6;
			white-space: pre-wrap;
			word-break: break-word;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
			color: var(--text);
		}

		.json-key {
			color: #22d3ee;
		}

		.json-string {
			color: #10b981;
		}

		.json-number {
			color: #f59e0b;
		}

		.json-boolean {
			color: #8b5cf6;
		}

		.json-null {
			color: var(--muted);
		}

		.btn {
			cursor: pointer;
			color: var(--accent);
			font-size: 12px;
			padding: 6px 12px;
			border: 1px solid var(--border);
			border-radius: 6px;
			background: #0f172a;
			transition: all 0.2s;
		}

		.btn:hover {
			background: rgba(34, 211, 238, 0.1);
		}

		.empty {
			color: var(--muted);
			font-style: italic;
			font-size: 14px;
		}

		.toast {
			position: fixed;
			bottom: 24px;
			right: 24px;
			background: #4e9614;
			color: var(--text);
			border: 1px solid rgba(255, 255, 255, 0.35);
			padding: 12px 20px;
			border-radius: 8px;
			font-size: 14px;
			font-weight: 600;
			opacity: 0;
			pointer-events: none;
			transform: translateY(20px);
			transition: all 0.3s ease;
			z-index: 9999;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
		}

		.toast.show {
			opacity: 1;
			transform: translateY(0);
		}

		.hidden {
			display: none;
		}

		.no-results {
			text-align: center;
			padding: 60px 20px;
			color: var(--muted);
		}

		.no-results h3 {
			font-size: 20px;
			margin-bottom: 8px;
		}

		.code-inline {
			background: rgba(34, 211, 238, 0.1);
			padding: 2px 6px;
			border-radius: 4px;
			font-family: 'Courier New', monospace;
			font-size: 12px;
			color: var(--accent);
		}

		.tag {
			display: inline-block;
			padding: 3px 8px;
			border-radius: 4px;
			font-size: 11px;
			font-weight: 600;
			margin-left: 6px;
		}

		.tag-required {
			background: rgba(239, 68, 68, 0.2);
			color: var(--danger);
		}

		.tag-optional {
			background: rgba(148, 163, 184, 0.2);
			color: var(--muted);
		}

		@media (max-width: 1024px) {
			.wrapper {
				flex-direction: column;
			}

			.sidebar {
				width: 100%;
				height: auto;
				position: relative;
				border-right: none;
				border-bottom: 1px solid var(--border);
			}

			.main-content {
				max-width: 100%;
				padding: 20px;
			}
		}

		.scroll-to-top {
			position: fixed;
			bottom: 80px;
			right: 24px;
			background: rgba(34, 211, 238, 0.2);
			border: 1px solid var(--accent);
			color: var(--accent);
			width: 44px;
			height: 44px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			opacity: 0;
			pointer-events: none;
			transition: all 0.3s;
			z-index: 1000;
		}

		.scroll-to-top.visible {
			opacity: 1;
			pointer-events: all;
		}

		.scroll-to-top:hover {
			background: rgba(34, 211, 238, 0.3);
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<!-- Sidebar Navigation -->
		<aside class="sidebar">
			<div class="sidebar-title">📚 API Docs</div>
			<div class="sidebar-search">
				<input type="text" id="sidebar-search" class="input" placeholder="Search categories..." oninput="filterSidebar()">
			</div>
			<ul class="category-nav" id="category-nav">
				<li class="category-nav-item">
					<a href="#" class="category-nav-link active" data-category="all" onclick="showAllCategories(event)">
						<span>📋 All Categories</span>
						<span class="category-nav-count">{{ array_sum(array_map('count', $groupedRoutes ?? [])) }}</span>
					</a>
				</li>
				@foreach(($groupedRoutes ?? []) as $category => $routes)
				<li class="category-nav-item">
					<a href="#category-{{ str_replace(' ', '-', strtolower($category)) }}" class="category-nav-link" data-category="{{ $category }}" onclick="showCategory(event, '{{ str_replace(' ', '-', strtolower($category)) }}')">
						<span>{{ $category }}</span>
						<span class="category-nav-count">{{ count($routes) }}</span>
					</a>
				</li>
				@endforeach
			</ul>
		</aside>

		<!-- Main Content -->
		<main class="main-content">
			<div class="header">
				<div class="title">
					📚 API Documentation
					<span id="current-category-indicator" class="current-category-indicator" style="display: none;"></span>
				</div>
				<div class="controls">
					<input id="q" class="input" style="min-width: 250px;" placeholder="Search endpoints... (Press / to focus)" oninput="applyFilters()">
					<span class="pill"><span id="count">0</span> endpoints</span>
					<button class="btn-action" onclick="expandAll()" title="Expand All (Ctrl+E)">Expand All</button>
					<button class="btn-action" onclick="collapseAll()" title="Collapse All (Ctrl+Q)">Collapse All</button>
					<button class="btn-action" onclick="showQuickActions()" title="Quick Actions (Ctrl+K)">⚡ Quick Actions</button>
				</div>
			</div>
			<div id="breadcrumb" class="breadcrumb" style="display: none;">
				<span class="breadcrumb-item" onclick="showAllCategories({preventDefault:()=>{},target:{closest:()=>document.querySelector('.category-nav-link[data-category=\"all\"]')}})">All Categories</span>
				<span class="breadcrumb-separator">→</span>
				<span class="breadcrumb-item active" id="breadcrumb-category"></span>
			</div>
			<div class="filters">
				<button class="toggle" data-method="GET">GET</button>
				<button class="toggle" data-method="POST">POST</button>
				<button class="toggle" data-method="PUT">PUT</button>
				<button class="toggle" data-method="PATCH">PATCH</button>
				<button class="toggle" data-method="DELETE">DELETE</button>
			</div>
			<div id="endpoints-container">
				@forelse(($groupedRoutes ?? []) as $category => $routes)
				<div class="category-section" id="category-{{ str_replace(' ', '-', strtolower($category)) }}" data-category="{{ $category }}">
					<div class="category-header" onclick="toggleCategory(this)">
						<div class="category-title">
							<span>{{ $category }}</span>
							<span class="category-count">{{ count($routes) }} endpoints</span>
						</div>
						<span class="category-toggle expanded">▼</span>
					</div>
					<div class="category-content">
						@foreach($routes as $r)
						<div class="endpoint-card" data-method="{{ $r['methods'][0] }}" data-uri="{{ $r['uri'] }}">
							<div class="endpoint-header">
								<span class="method-badge {{ $r['methods'][0] }}">{{ $r['methods'][0] }}</span>
								<div class="endpoint-path">
									<div class="path-code">
										{{ $r['uri'] }}
										<button class="copy-btn" onclick="copy('{{ $r['uri'] }}')">Copy URL</button>
									</div>
									@if($r['description'])
									<div class="description">{{ $r['description'] }}</div>
									@endif
								</div>
							</div>

							@if(!empty($r['headers']))
							<div class="section">
								<div class="section-title">🔐 Request Headers</div>
								<table class="param-table">
									<thead>
										<tr>
											<th style="width: 30%">Header Name</th>
											<th>Value / Description</th>
										</tr>
									</thead>
									<tbody>
										@foreach($r['headers'] as $key => $value)
										<tr>
											<td><span class="param-name">{{ $key }}</span></td>
											<td class="param-desc">{{ $value }}</td>
										</tr>
										@endforeach
									</tbody>
								</table>
							</div>
							@endif

							@if(!empty($r['query_params']))
							<div class="section">
								<div class="section-title">🔍 Query Parameters</div>
								<table class="param-table">
									<thead>
										<tr>
											<th style="width: 25%">Parameter Name</th>
											<th style="width: 25%">Type</th>
											<th>Validation Rules & Description</th>
										</tr>
									</thead>
									<tbody>
										@foreach($r['query_params'] as $key => $value)
										@php
											$parts = explode('|', $value);
											$required = strpos($value, 'required') !== false;
											$type = 'string';
											$rules = [];
											$desc = '';

											foreach($parts as $part) {
												$part = trim($part);
												if(strpos($part, 'required') !== false || strpos($part, 'optional') !== false) {
													continue;
												} elseif(strpos($part, 'in:') === 0) {
													$enumValues = str_replace('in:', '', $part);
													$rules[] = 'Allowed: ' . str_replace(',', ', ', $enumValues);
												} elseif(strpos($part, 'min:') === 0 || strpos($part, 'max:') === 0 || strpos($part, 'default:') === 0) {
													$rules[] = $part;
												} elseif(in_array($part, ['string', 'integer', 'boolean', 'date', 'array'])) {
													$type = $part;
												} else {
													$desc .= $desc ? ' ' : '';
													$desc .= $part;
												}
											}

											if(!empty($rules)) {
												$finalDesc = implode(', ', $rules);
												if($desc) {
													$finalDesc .= ' - ' . $desc;
												}
											} else {
												$finalDesc = $desc ?: $value;
											}
										@endphp
										<tr>
											<td>
												<span class="param-name">{{ $key }}</span>
												@if($required)
												<span class="tag tag-required">Required</span>
												@else
												<span class="tag tag-optional">Optional</span>
												@endif
											</td>
											<td class="param-type">
												<span class="code-inline" style="text-transform: capitalize;">{{ ucfirst($type) }}</span>
											</td>
											<td class="param-desc">{{ $finalDesc }}</td>
										</tr>
										@endforeach
									</tbody>
								</table>
							</div>
							@endif

							@if(!empty($r['body']))
							<div class="section">
								<div class="section-title">📦 Request Body Parameters</div>
								<table class="param-table">
									<thead>
										<tr>
											<th style="width: 25%">Field Name</th>
											<th style="width: 25%">Type</th>
											<th>Validation Rules & Description</th>
										</tr>
									</thead>
									<tbody>
										@foreach($r['body'] as $key => $value)
										@php
											$fieldType = 'string';
											$fieldDesc = '';
											if (is_string($value)) {
												// Parse validation rules like "required|string|in:pending,processing,completed"
												$parts = explode('|', $value);
												$required = strpos($value, 'required') !== false;
												$rules = [];
												$descParts = [];

												foreach($parts as $part) {
													$part = trim($part);
													if (strpos($part, 'required') !== false || strpos($part, 'nullable') !== false) {
														continue;
													} elseif (strpos($part, 'in:') === 0) {
														$enumValues = str_replace('in:', '', $part);
														$rules[] = 'Allowed values: ' . str_replace(',', ', ', $enumValues);
													} elseif (strpos($part, 'min:') === 0 || strpos($part, 'max:') === 0) {
														$rules[] = $part;
													} elseif (in_array($part, ['string', 'integer', 'boolean', 'date', 'array', 'email'])) {
														$fieldType = $part;
													} else {
														$descParts[] = $part;
													}
												}

												if (!empty($rules)) {
													$fieldDesc = implode(', ', $rules);
													if (!empty($descParts)) {
														$fieldDesc .= ' - ' . implode(' ', $descParts);
													}
												} else {
													$fieldDesc = implode(' ', $descParts) ?: $value;
												}

												if (!$fieldDesc) {
													$fieldDesc = 'No additional validation rules';
												}
											} elseif (is_array($value)) {
												$fieldType = 'array';
												$fieldDesc = 'Array of objects';
											} elseif (is_bool($value)) {
												$fieldType = 'boolean';
												$fieldDesc = 'true or false';
											} elseif (is_int($value)) {
												$fieldType = 'integer';
												$fieldDesc = 'Numeric value';
											} elseif (is_float($value)) {
												$fieldType = 'float';
												$fieldDesc = 'Decimal number';
											}

											$isRequired = is_string($value) && strpos($value, 'required') !== false;
										@endphp
										<tr>
											<td>
												<span class="param-name">{{ $key }}</span>
												@if($isRequired)
												<span class="tag tag-required">Required</span>
												@else
												<span class="tag tag-optional">Optional</span>
												@endif
											</td>
											<td class="param-type">
												<span class="code-inline" style="text-transform: capitalize;">{{ ucfirst($fieldType) }}</span>
											</td>
											<td class="param-desc">{{ $fieldDesc }}</td>
										</tr>
										@endforeach
									</tbody>
								</table>
								<div class="json-box" style="margin-top: 16px;">
									<div class="json-box-header">
										<span style="color: var(--muted); font-size: 13px; font-weight: 600;">📄 JSON Request Example</span>
										<button class="btn" onclick="copy({{ json_encode($r['body'], JSON_UNESCAPED_SLASHES) }})">Copy JSON</button>
									</div>
									<pre id="json-{{ md5($r['uri'] . 'body') }}" style="font-size: 13px;">{{ json_encode($r['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
								</div>
							</div>
							@endif

							@if(!empty($r['response']))
							<div class="section">
								<div class="section-title">✅ Success Response</div>
								<div class="json-box">
									<div class="json-box-header">
										<span style="color: var(--muted); font-size: 13px; font-weight: 600;">📥 Response Example</span>
										<button class="btn" onclick="copy({{ json_encode($r['response'], JSON_UNESCAPED_SLASHES) }})">Copy JSON</button>
									</div>
									<pre id="json-{{ md5($r['uri'] . 'response') }}" style="font-size: 13px;">{{ json_encode($r['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
								</div>
							</div>
							@endif

							@if(empty($r['headers']) && empty($r['query_params']) && empty($r['body']) && empty($r['response']))
							<div class="empty" style="padding: 20px; text-align: center; color: var(--muted); font-style: italic;">
								No additional information available for this endpoint.
							</div>
							@endif
						</div>
						@endforeach
					</div>
				</div>
				@empty
				<div class="no-results">
					<h3>No API endpoints found</h3>
					<p>Check your API documentation configuration.</p>
				</div>
				@endforelse
			</div>
		</main>
	</div>

	<!-- Scroll to Top Button -->
	<button class="scroll-to-top" onclick="scrollToTop()" title="Scroll to top">↑</button>

	<!-- Toast notification -->
	<div id="toast" class="toast">Copied!</div>

	<!-- Overlay for modals -->
	<div id="overlay" class="overlay" onclick="closeQuickActions()"></div>

	<!-- Quick Actions Menu -->
	<div id="quick-actions-menu" class="quick-actions-menu">
		<div class="quick-actions-header">
			<div class="quick-actions-title">⚡ Quick Actions</div>
			<button class="close-btn" onclick="closeQuickActions()">×</button>
		</div>
		<div class="quick-action-item" onclick="exportAllEndpoints()">
			<span class="quick-action-label">📥 Export All Endpoints (JSON)</span>
			<span class="keyboard-shortcut">Ctrl+S</span>
		</div>
		<div class="quick-action-item" onclick="copyAllUrls()">
			<span class="quick-action-label">📋 Copy All Endpoint URLs</span>
		</div>
		<div class="quick-action-item" onclick="focusSearch()">
			<span class="quick-action-label">🔍 Focus Search</span>
			<span class="keyboard-shortcut">/</span>
		</div>
		<div class="quick-action-item" onclick="showAllCategories({preventDefault:()=>{},target:{closest:()=>document.querySelector('.category-nav-link[data-category=\"all\"]')}}); closeQuickActions();">
			<span class="quick-action-label">📋 Show All Categories</span>
		</div>
		<div class="quick-action-item" onclick="scrollToTop(); closeQuickActions();">
			<span class="quick-action-label">⬆️ Scroll to Top</span>
			<span class="keyboard-shortcut">Ctrl+↑</span>
		</div>
		<div class="quick-action-item" onclick="toggleDarkMode()">
			<span class="quick-action-label">🌙 Toggle Theme</span>
		</div>
	</div>

	<script>
		const allCards = Array.from(document.querySelectorAll('.endpoint-card'));
		const allCategories = Array.from(document.querySelectorAll('.category-section'));
		const methods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
		const methodToggles = { GET: false, POST: false, PUT: false, PATCH: false, DELETE: false };

		function showToast(message = "Copied!") {
			const toast = document.getElementById('toast');
			toast.textContent = message;
			toast.classList.add('show');
			setTimeout(() => toast.classList.remove('show'), 2000);
		}

		function copy(text) {
			const textToCopy = typeof text === 'string' ? text : JSON.stringify(text, null, 2);
			navigator.clipboard.writeText(textToCopy).then(() => {
				showToast("Copied to clipboard!");
			}).catch(() => {
				showToast("Failed to copy");
			});
		}

		function toggleCategory(header) {
			const section = header.closest('.category-section');
			const content = section.querySelector('.category-content');
			const toggle = header.querySelector('.category-toggle');

			content.classList.toggle('collapsed');
			toggle.classList.toggle('expanded');
		}

		function expandAll() {
			allCategories.forEach(section => {
				const content = section.querySelector('.category-content');
				const toggle = section.querySelector('.category-toggle');
				content.classList.remove('collapsed');
				toggle.classList.add('expanded');
			});
		}

		function collapseAll() {
			allCategories.forEach(section => {
				const content = section.querySelector('.category-content');
				const toggle = section.querySelector('.category-toggle');
				content.classList.add('collapsed');
				toggle.classList.remove('expanded');
			});
		}

		function filterSidebar() {
			const search = document.getElementById('sidebar-search').value.toLowerCase();
			const navItems = document.querySelectorAll('.category-nav-item');

			navItems.forEach(item => {
				const text = item.textContent.toLowerCase();
				item.style.display = text.includes(search) ? '' : 'none';
			});
		}

		// Show only specific category
		function showCategory(event, categoryId) {
			event.preventDefault();

			// Hide all categories
			allCategories.forEach(section => {
				section.classList.add('hidden');
			});

			// Show selected category
			const targetSection = document.getElementById('category-' + categoryId);
			if (targetSection) {
				targetSection.classList.remove('hidden');

				// Expand the category content
				const content = targetSection.querySelector('.category-content');
				const toggle = targetSection.querySelector('.category-toggle');
				if (content) {
					content.classList.remove('collapsed');
					toggle.classList.add('expanded');
				}

				// Scroll to top of main content
				document.querySelector('.main-content').scrollTo({ top: 0, behavior: 'smooth' });

				// Update breadcrumb
				const categoryName = targetSection.getAttribute('data-category');
				updateBreadcrumb(categoryName);

				// Save preferences
				savePreferences();
			}

			// Update active state
			document.querySelectorAll('.category-nav-link').forEach(l => l.classList.remove('active'));
			event.target.closest('.category-nav-link').classList.add('active');

			// Show "Show All" button
			showShowAllButton();
		}

		// Show all categories
		function showAllCategories(event) {
			if (event && event.preventDefault) {
				event.preventDefault();
			}

			// Show all categories
			allCategories.forEach(section => {
				section.classList.remove('hidden');
			});

			// Update active state
			document.querySelectorAll('.category-nav-link').forEach(l => l.classList.remove('active'));
			const allLink = document.querySelector('.category-nav-link[data-category="all"]');
			if (allLink) {
				allLink.classList.add('active');
			}

			// Hide "Show All" button
			hideShowAllButton();

			// Hide breadcrumb
			hideBreadcrumb();

			// Save preferences
			savePreferences();

			// Scroll to top
			document.querySelector('.main-content').scrollTo({ top: 0, behavior: 'smooth' });
		}

		// Update breadcrumb
		function updateBreadcrumb(categoryName) {
			const breadcrumb = document.getElementById('breadcrumb');
			const breadcrumbCategory = document.getElementById('breadcrumb-category');
			const indicator = document.getElementById('current-category-indicator');

			if (breadcrumb && breadcrumbCategory) {
				breadcrumb.style.display = 'flex';
				breadcrumbCategory.textContent = categoryName;
			}

			if (indicator) {
				indicator.textContent = categoryName;
				indicator.style.display = 'inline-block';
			}
		}

		// Hide breadcrumb
		function hideBreadcrumb() {
			const breadcrumb = document.getElementById('breadcrumb');
			const indicator = document.getElementById('current-category-indicator');

			if (breadcrumb) {
				breadcrumb.style.display = 'none';
			}

			if (indicator) {
				indicator.style.display = 'none';
			}
		}

		// Show "Show All" button
		function showShowAllButton() {
			let showAllBtn = document.getElementById('show-all-btn');
			if (!showAllBtn) {
				showAllBtn = document.createElement('button');
				showAllBtn.id = 'show-all-btn';
				showAllBtn.className = 'show-all-btn';
				showAllBtn.textContent = '📋 Show All Categories';
				showAllBtn.onclick = function(e) {
					e.preventDefault();
					showAllCategories({ preventDefault: () => {}, target: { closest: () => document.querySelector('.category-nav-link[data-category="all"]') } });
				};
				document.querySelector('.sidebar').appendChild(showAllBtn);
			}
			showAllBtn.classList.remove('hidden');
		}

		// Hide "Show All" button
		function hideShowAllButton() {
			const showAllBtn = document.getElementById('show-all-btn');
			if (showAllBtn) {
				showAllBtn.classList.add('hidden');
			}
		}

		// Scroll to top functionality
		function scrollToTop() {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		}

		// Show/hide scroll to top button
		let isScrolling = false;
		window.addEventListener('scroll', () => {
			const scrollBtn = document.querySelector('.scroll-to-top');
			if (window.scrollY > 300) {
				scrollBtn.classList.add('visible');
			} else {
				scrollBtn.classList.remove('visible');
			}
		});

		// Update active category in sidebar based on scroll position
		function updateActiveCategory(sectionId) {
			const navLinks = document.querySelectorAll('.category-nav-link');

			navLinks.forEach(link => {
				const linkHref = link.getAttribute('href');
				if (linkHref === `#${sectionId}`) {
					link.classList.add('active');
					// Scroll sidebar item into view if needed
					const sidebar = document.querySelector('.sidebar');
					const linkRect = link.getBoundingClientRect();
					const sidebarRect = sidebar.getBoundingClientRect();

					if (linkRect.top < sidebarRect.top || linkRect.bottom > sidebarRect.bottom) {
						link.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
					}
				} else {
					link.classList.remove('active');
				}
			});
		}

		// Use Intersection Observer for efficient scroll detection
		function initScrollObserver() {
			// Use a sentinel element approach - check which section is closest to top
			const categorySections = Array.from(document.querySelectorAll('.category-section'));

			const options = {
				root: null,
				rootMargin: '-100px 0px -70% 0px', // Trigger when section header is ~100px from top
				threshold: [0, 0.1, 0.5, 1]
			};

			// Track which sections are intersecting
			const intersectingSections = new Map();

			const observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					const sectionId = entry.target.getAttribute('id');

					if (entry.isIntersecting) {
						intersectingSections.set(sectionId, {
							element: entry.target,
							intersectionRatio: entry.intersectionRatio,
							boundingTop: entry.boundingClientRect.top
						});
					} else {
						intersectingSections.delete(sectionId);
					}

					// Find the section closest to the top
					if (intersectingSections.size > 0) {
						let closestSection = null;
						let minDistance = Infinity;

						intersectingSections.forEach((data, id) => {
							const distance = Math.abs(data.boundingTop - 100); // Target is 100px from top
							if (distance < minDistance) {
								minDistance = distance;
								closestSection = id;
							}
						});

						if (closestSection && !isScrolling) {
							updateActiveCategory(closestSection);
						}
					} else {
						// Fallback: check scroll position manually
						if (!isScrolling) {
							checkScrollPosition();
						}
					}
				});
			}, options);

			// Observe all category sections
			categorySections.forEach(section => {
				observer.observe(section);
			});

			// Fallback function for edge cases
			function checkScrollPosition() {
				const scrollPosition = window.scrollY + 150;
				let currentActive = null;

				categorySections.forEach(section => {
					const sectionTop = section.offsetTop;
					const sectionHeight = section.offsetHeight;
					const sectionId = section.getAttribute('id');

					if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
						currentActive = sectionId;
					}
				});

				// If at top, activate first section
				if (!currentActive && window.scrollY < 200) {
					const firstSection = categorySections[0];
					if (firstSection) {
						currentActive = firstSection.getAttribute('id');
					}
				}

				if (currentActive) {
					updateActiveCategory(currentActive);
				}
			}

			// Also check on scroll for better accuracy
			window.addEventListener('scroll', () => {
				if (!isScrolling && intersectingSections.size === 0) {
					checkScrollPosition();
				}
			}, { passive: true });
		}

		// Highlight JSON syntax
		function highlightJSON() {
			document.querySelectorAll('pre').forEach(pre => {
				if (pre.id && pre.id.startsWith('json-')) {
					let text = pre.textContent;
					// Simple JSON highlighting
					text = text.replace(/(".*?")\s*:/g, '<span class="json-key">$1</span>:');
					text = text.replace(/:\s*(".*?")/g, ': <span class="json-string">$1</span>');
					text = text.replace(/:\s*(\d+\.?\d*)/g, ': <span class="json-number">$1</span>');
					text = text.replace(/:\s*(true|false)/g, ': <span class="json-boolean">$1</span>');
					text = text.replace(/:\s*(null)/g, ': <span class="json-null">$1</span>');
					pre.innerHTML = text;
				}
			});
		}

		function applyFilters() {
			const q = document.getElementById('q').value.toLowerCase();
			const anyOn = Object.values(methodToggles).some(Boolean);
			let visible = 0;

			allCategories.forEach(categorySection => {
				// Skip hidden categories (when viewing a single category)
				if (categorySection.classList.contains('hidden')) {
					return;
				}

				const cards = categorySection.querySelectorAll('.endpoint-card');
				let categoryVisible = 0;

				cards.forEach(card => {
					const method = card.getAttribute('data-method');
					const uri = card.getAttribute('data-uri').toLowerCase();
					const text = card.innerText.toLowerCase();
					const categoryName = categorySection.getAttribute('data-category').toLowerCase();

					const bySearch = text.includes(q) || uri.includes(q) || categoryName.includes(q);
					let byMethod = true;
					if (anyOn) {
						byMethod = methods.some(m => methodToggles[m] && method === m);
					}

					const show = bySearch && byMethod;
					card.style.display = show ? '' : 'none';
					if (show) {
						visible++;
						categoryVisible++;
					}
				});

				// Show/hide category section based on visible endpoints
				if (categoryVisible > 0) {
					categorySection.style.display = '';
					// Expand category if it has visible items
					const content = categorySection.querySelector('.category-content');
					const toggle = categorySection.querySelector('.category-toggle');
					if (content && content.classList.contains('collapsed')) {
						content.classList.remove('collapsed');
						toggle.classList.add('expanded');
					}
				} else {
					categorySection.style.display = 'none';
				}
			});

			document.getElementById('count').textContent = visible;

			const container = document.getElementById('endpoints-container');
			if (visible === 0 && (q || anyOn)) {
				if (!container.querySelector('.no-results')) {
					const noResults = document.createElement('div');
					noResults.className = 'no-results';
					noResults.innerHTML = '<h3>No endpoints found</h3><p>Try adjusting your search or filters.</p>';
					container.appendChild(noResults);
				}
			} else {
				const noResults = container.querySelector('.no-results');
				if (noResults) noResults.remove();
			}
		}

		// Wire up method filter buttons
		document.querySelectorAll('.toggle[data-method]').forEach(btn => {
			btn.addEventListener('click', () => {
				const m = btn.getAttribute('data-method');
				methodToggles[m] = !methodToggles[m];
				btn.classList.toggle('active', methodToggles[m]);
				applyFilters();
			});
		});

		// Keyboard shortcuts
		document.addEventListener('keydown', (e) => {
			// Press / to focus search
			if (e.key === '/' && !e.ctrlKey && !e.metaKey && e.target.tagName !== 'INPUT') {
				e.preventDefault();
				focusSearch();
			}

			// Ctrl+K or Cmd+K for quick actions
			if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
				e.preventDefault();
				showQuickActions();
			}

			// Ctrl+E to expand all
			if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
				e.preventDefault();
				expandAll();
			}

			// Ctrl+Q to collapse all
			if ((e.ctrlKey || e.metaKey) && e.key === 'q') {
				e.preventDefault();
				collapseAll();
			}

			// Ctrl+S to export
			if ((e.ctrlKey || e.metaKey) && e.key === 's' && e.target.tagName !== 'INPUT') {
				e.preventDefault();
				exportAllEndpoints();
			}

			// Escape to close modals
			if (e.key === 'Escape') {
				closeQuickActions();
			}

			// Ctrl+Arrow Up to scroll to top
			if ((e.ctrlKey || e.metaKey) && e.key === 'ArrowUp') {
				e.preventDefault();
				scrollToTop();
			}
		});

		// Quick Actions functions
		function showQuickActions() {
			const menu = document.getElementById('quick-actions-menu');
			const overlay = document.getElementById('overlay');
			if (menu && overlay) {
				menu.classList.add('show');
				overlay.classList.add('show');
			}
		}

		function closeQuickActions() {
			const menu = document.getElementById('quick-actions-menu');
			const overlay = document.getElementById('overlay');
			if (menu && overlay) {
				menu.classList.remove('show');
				overlay.classList.remove('show');
			}
		}

		function focusSearch() {
			const searchInput = document.getElementById('q');
			if (searchInput) {
				searchInput.focus();
				searchInput.select();
			}
		}

		function exportAllEndpoints() {
			const endpoints = [];
			allCategories.forEach(section => {
				const category = section.getAttribute('data-category');
				const cards = section.querySelectorAll('.endpoint-card');

				cards.forEach(card => {
					const method = card.getAttribute('data-method');
					const uri = card.getAttribute('data-uri');
					const description = card.querySelector('.description')?.textContent || '';

					endpoints.push({
						method: method,
						uri: uri,
						category: category,
						description: description.trim()
					});
				});
			});

			const dataStr = JSON.stringify(endpoints, null, 2);
			const dataBlob = new Blob([dataStr], { type: 'application/json' });
			const url = URL.createObjectURL(dataBlob);
			const link = document.createElement('a');
			link.href = url;
			link.download = 'api-endpoints-' + new Date().toISOString().split('T')[0] + '.json';
			link.click();
			URL.revokeObjectURL(url);

			showToast('Endpoints exported!');
			closeQuickActions();
		}

		function copyAllUrls() {
			const urls = [];
			allCategories.forEach(section => {
				const cards = section.querySelectorAll('.endpoint-card');
				cards.forEach(card => {
					const method = card.getAttribute('data-method');
					const uri = card.getAttribute('data-uri');
					urls.push(`${method} ${uri}`);
				});
			});

			navigator.clipboard.writeText(urls.join('\n')).then(() => {
				showToast('All URLs copied!');
				closeQuickActions();
			}).catch(() => {
				showToast('Failed to copy URLs');
			});
		}

		function toggleDarkMode() {
			showToast('Theme toggle coming soon!');
			closeQuickActions();
		}

		// Load saved preferences
		function loadPreferences() {
			const savedView = localStorage.getItem('api-docs-view-mode');
			if (savedView === 'single-category') {
				// Could restore last viewed category
			}
		}

		// Save preferences
		function savePreferences() {
			const hasHiddenCategories = Array.from(allCategories).some(s => s.classList.contains('hidden'));
			localStorage.setItem('api-docs-view-mode', hasHiddenCategories ? 'single-category' : 'all');
		}

		window.addEventListener('DOMContentLoaded', () => {
			applyFilters();
			highlightJSON();
			initScrollObserver();
			loadPreferences();

			// Set initial active category
			setTimeout(() => {
				const firstSection = document.querySelector('.category-section');
				if (firstSection) {
					updateActiveCategory(firstSection.getAttribute('id'));
				}
			}, 100);

			// Initialize: Show all categories by default
			allCategories.forEach(section => {
				section.classList.remove('hidden');
			});
			hideShowAllButton();
			hideBreadcrumb();
		});
	</script>
</body>

</html>
