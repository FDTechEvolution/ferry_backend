@extends('layouts.ajaxmodal')

@section('content')
@php
    $selectedCount = collect($routes)->where('isactive', 'Y')->count();
@endphp

<div class="modal-header">
    <div>
        <h4 class="modal-title m-0">เลือกเส้นทาง (Route)</h4>
        <small class="text-muted">เลือกเส้นทางที่ใช้โปรโมชั่นนี้ได้ (เลือกได้มากกว่า 1)</small>
    </div>
    <button type="button" class="close pointer" data-bs-dismiss="modal" aria-label="Close">
        <span class="fi fi-close" aria-hidden="true"></span>
    </button>
</div>

<form novalidate class="bs-validate" id="frm-promotion-routes" method="POST" action="{{ route('promotion.storeroute') }}">
    @csrf
    <input type="hidden" name="promotion_id" value="{{ $id }}">
    <input type="hidden" name="type" value="ROUTE">

    <div class="modal-body p-3">
        <div class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-7">
                <label class="form-label form-label-sm mb-1" for="route-filter-input">ค้นหาเส้นทาง</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fi fi-search"></i></span>
                    <input type="search" id="route-filter-input" class="form-control"
                        placeholder="พิมพ์ partner / สถานีต้นทาง-ปลายทาง / เวลา..." autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="btn btn-sm btn-outline-primary w-100" id="btn-select-visible-routes">
                    Select filtered
                </button>
            </div>
            <div class="col-6 col-md-2">
                <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="btn-clear-selected-routes">
                    Clear
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">
                แสดง <span id="route-visible-count">{{ count($routes) }}</span> / {{ count($routes) }} เส้นทาง
            </small>
            <small class="fw-semibold">
                เลือกแล้ว <span id="route-selected-count" class="text-success">{{ $selectedCount }}</span> เส้นทาง
            </small>
        </div>

        <div class="border rounded" style="max-height: 420px; overflow-y: auto;">
            <table class="table table-sm table-hover mb-0" id="route-select-table">
                <thead class="table-light sticky-top">
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <input class="form-check-input" type="checkbox" id="route-check-all" title="Select all visible">
                        </th>
                        <th>Partner</th>
                        <th>Route</th>
                        <th class="text-center" style="width: 110px;">Time</th>
                        <th class="text-center" style="width: 90px;">Promo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($routes as $index => $route)
                        @php
                            $depart = date('H:i', strtotime($route->depart_time));
                            $arrive = date('H:i', strtotime($route->arrive_time));
                            $searchText = strtolower(implode(' ', [
                                $route->name ?? '',
                                $route->route_name ?? '',
                                $depart,
                                $arrive,
                            ]));
                        @endphp
                        <tr class="route-row" data-search="{{ e($searchText) }}">
                            <td class="text-center align-middle">
                                <input class="form-check-input route-checkbox" type="checkbox"
                                    name="routes[]"
                                    value="{{ $route->route_id }}"
                                    id="route-{{ $route->route_id }}"
                                    @checked(($route->isactive ?? null) == 'Y')>
                            </td>
                            <td class="align-middle">
                                <label class="form-check-label w-100 mb-0 cursor-pointer" for="route-{{ $route->route_id }}">
                                    {{ $route->name }}
                                </label>
                            </td>
                            <td class="align-middle">
                                <label class="form-check-label w-100 mb-0 cursor-pointer" for="route-{{ $route->route_id }}">
                                    {{ $route->route_name }}
                                </label>
                            </td>
                            <td class="text-center align-middle">{{ $depart }}/{{ $arrive }}</td>
                            <td class="text-center align-middle">
                                @if (($route->ispromocode ?? null) == 'Y')
                                    <i class="fa-solid fa-circle-check text-success" title="Open to use promotion"></i>
                                @else
                                    <i class="fa-solid fa-circle-xmark text-muted" title="Not open for promotion"></i>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">ไม่พบเส้นทาง</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-muted smaller mt-2 mb-0">
            * ถ้าไม่เลือกเส้นทางเลย = ไม่จำกัดเฉพาะ route
        </p>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-success">SAVE</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </div>
</form>
@stop

@section('script')
<script>
(function () {
    const filterInput = document.getElementById('route-filter-input');
    const rows = Array.from(document.querySelectorAll('#route-select-table .route-row'));
    const checkboxes = () => Array.from(document.querySelectorAll('#route-select-table .route-checkbox'));
    const visibleCountEl = document.getElementById('route-visible-count');
    const selectedCountEl = document.getElementById('route-selected-count');
    const checkAll = document.getElementById('route-check-all');

    function updateSelectedCount() {
        const selected = checkboxes().filter((cb) => cb.checked).length;
        if (selectedCountEl) selectedCountEl.textContent = selected;
    }

    function updateVisibleCount() {
        const visible = rows.filter((row) => row.style.display !== 'none').length;
        if (visibleCountEl) visibleCountEl.textContent = visible;

        const visibleChecks = rows
            .filter((row) => row.style.display !== 'none')
            .map((row) => row.querySelector('.route-checkbox'))
            .filter(Boolean);

        if (checkAll) {
            checkAll.checked = visibleChecks.length > 0 && visibleChecks.every((cb) => cb.checked);
            checkAll.indeterminate = visibleChecks.some((cb) => cb.checked) && !checkAll.checked;
        }
    }

    function applyFilter() {
        const q = (filterInput?.value || '').trim().toLowerCase();
        rows.forEach((row) => {
            const hay = row.getAttribute('data-search') || '';
            row.style.display = !q || hay.includes(q) ? '' : 'none';
        });
        updateVisibleCount();
    }

    filterInput?.addEventListener('input', applyFilter);

    document.getElementById('btn-select-visible-routes')?.addEventListener('click', () => {
        rows.filter((row) => row.style.display !== 'none').forEach((row) => {
            const cb = row.querySelector('.route-checkbox');
            if (cb) cb.checked = true;
        });
        updateSelectedCount();
        updateVisibleCount();
    });

    document.getElementById('btn-clear-selected-routes')?.addEventListener('click', () => {
        checkboxes().forEach((cb) => { cb.checked = false; });
        updateSelectedCount();
        updateVisibleCount();
    });

    checkAll?.addEventListener('change', () => {
        rows.filter((row) => row.style.display !== 'none').forEach((row) => {
            const cb = row.querySelector('.route-checkbox');
            if (cb) cb.checked = checkAll.checked;
        });
        updateSelectedCount();
        updateVisibleCount();
    });

    checkboxes().forEach((cb) => {
        cb.addEventListener('change', () => {
            updateSelectedCount();
            updateVisibleCount();
        });
    });

    rows.forEach((row) => {
        row.addEventListener('click', (e) => {
            if (e.target.closest('input, label, a, button')) return;
            const cb = row.querySelector('.route-checkbox');
            if (!cb) return;
            cb.checked = !cb.checked;
            cb.dispatchEvent(new Event('change'));
        });
    });

    updateSelectedCount();
    updateVisibleCount();
    filterInput?.focus();
})();
</script>
@stop
