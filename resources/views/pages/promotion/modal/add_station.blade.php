@extends('layouts.ajaxmodal')

@section('content')
@php
    $isFrom = $type === 'STATION_FROM';
    $title = $isFrom ? 'สถานีต้นทาง (Station From)' : 'สถานีปลายทาง (Station To)';
    $hint = $isFrom
        ? 'เลือกสถานีต้นทางที่ใช้โปรโมชั่นนี้ได้ (เลือกได้มากกว่า 1)'
        : 'เลือกสถานีปลายทางที่ใช้โปรโมชั่นนี้ได้ (เลือกได้มากกว่า 1)';
    $selectedCount = collect($stations)->where('isactive', 'Y')->count();
@endphp

<div class="modal-header">
    <div>
        <h4 class="modal-title m-0">{{ $title }}</h4>
        <small class="text-muted">{{ $hint }}</small>
    </div>
    <button type="button" class="close pointer" data-bs-dismiss="modal" aria-label="Close">
        <span class="fi fi-close" aria-hidden="true"></span>
    </button>
</div>

<form novalidate class="bs-validate" id="frm-promotion-stations" method="POST" action="{{ route('promotion.storestation') }}">
    @csrf
    <input type="hidden" name="promotion_id" value="{{ $id }}">
    <input type="hidden" name="type" value="{{ $type }}">

    <div class="modal-body p-3">
        <div class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-7">
                <label class="form-label form-label-sm mb-1" for="station-filter-input">ค้นหาสถานี</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fi fi-search"></i></span>
                    <input type="search" id="station-filter-input" class="form-control"
                        placeholder="พิมพ์ชื่อสถานี / nickname เพื่อกรอง..." autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="btn btn-sm btn-outline-primary w-100" id="btn-select-visible">
                    Select filtered
                </button>
            </div>
            <div class="col-6 col-md-2">
                <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="btn-clear-selected">
                    Clear
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">
                แสดง <span id="station-visible-count">{{ count($stations) }}</span> / {{ count($stations) }} สถานี
            </small>
            <small class="fw-semibold">
                เลือกแล้ว <span id="station-selected-count" class="text-success">{{ $selectedCount }}</span> สถานี
            </small>
        </div>

        <div class="border rounded" style="max-height: 420px; overflow-y: auto;">
            <table class="table table-sm table-hover mb-0" id="station-select-table">
                <thead class="table-light sticky-top">
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <input class="form-check-input" type="checkbox" id="station-check-all" title="Select all visible">
                        </th>
                        <th>Station Name</th>
                        <th style="width: 120px;">Nickname</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stations as $station)
                        @php
                            $label = trim(($station->nickname ? $station->nickname . ' - ' : '') . $station->name);
                            $searchText = strtolower(($station->name ?? '') . ' ' . ($station->nickname ?? '') . ' ' . ($station->thai_name ?? ''));
                        @endphp
                        <tr class="station-row" data-search="{{ e($searchText) }}">
                            <td class="text-center align-middle">
                                <input class="form-check-input station-checkbox" type="checkbox"
                                    name="stations[]"
                                    value="{{ $station->id }}"
                                    id="station-{{ $type }}-{{ $station->id }}"
                                    @checked(($station->isactive ?? null) === 'Y')>
                            </td>
                            <td class="align-middle">
                                <label class="form-check-label w-100 mb-0 cursor-pointer" for="station-{{ $type }}-{{ $station->id }}">
                                    {{ $station->name }}
                                    @if (!empty($station->thai_name))
                                        <small class="text-muted d-block">{{ $station->thai_name }}</small>
                                    @endif
                                </label>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-secondary-soft">{{ $station->nickname ?: '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">ไม่พบสถานี</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-muted smaller mt-2 mb-0">
            * ถ้าไม่เลือกสถานีเลย = ใช้ได้ทุกสถานี{{ $isFrom ? 'ต้นทาง' : 'ปลายทาง' }}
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
    const filterInput = document.getElementById('station-filter-input');
    const rows = Array.from(document.querySelectorAll('#station-select-table .station-row'));
    const checkboxes = () => Array.from(document.querySelectorAll('#station-select-table .station-checkbox'));
    const visibleCountEl = document.getElementById('station-visible-count');
    const selectedCountEl = document.getElementById('station-selected-count');
    const checkAll = document.getElementById('station-check-all');

    function updateSelectedCount() {
        const selected = checkboxes().filter((cb) => cb.checked).length;
        if (selectedCountEl) selectedCountEl.textContent = selected;
    }

    function updateVisibleCount() {
        const visible = rows.filter((row) => row.style.display !== 'none').length;
        if (visibleCountEl) visibleCountEl.textContent = visible;

        const visibleChecks = rows
            .filter((row) => row.style.display !== 'none')
            .map((row) => row.querySelector('.station-checkbox'))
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

    document.getElementById('btn-select-visible')?.addEventListener('click', () => {
        rows.filter((row) => row.style.display !== 'none').forEach((row) => {
            const cb = row.querySelector('.station-checkbox');
            if (cb) cb.checked = true;
        });
        updateSelectedCount();
        updateVisibleCount();
    });

    document.getElementById('btn-clear-selected')?.addEventListener('click', () => {
        checkboxes().forEach((cb) => { cb.checked = false; });
        updateSelectedCount();
        updateVisibleCount();
    });

    checkAll?.addEventListener('change', () => {
        rows.filter((row) => row.style.display !== 'none').forEach((row) => {
            const cb = row.querySelector('.station-checkbox');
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

    // Click row (except checkbox itself) to toggle
    rows.forEach((row) => {
        row.addEventListener('click', (e) => {
            if (e.target.closest('input, label, a, button')) return;
            const cb = row.querySelector('.station-checkbox');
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
